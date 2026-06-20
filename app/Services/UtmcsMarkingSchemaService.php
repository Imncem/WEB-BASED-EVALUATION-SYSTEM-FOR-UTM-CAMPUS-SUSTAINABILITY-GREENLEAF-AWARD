<?php

namespace App\Services;

use App\Models\Submission;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class UtmcsMarkingSchemaService
{
    public function rawSchema(): array
    {
        return config('utmcs_marking.sections', []);
    }

    public function orderedSections(): array
    {
        $submissionSections = collect(config('utmcs.sections'))
            ->keyBy('slug');

        return collect($this->rawSchema())
            ->map(function (array $section, string $slug) use ($submissionSections) {
                $submissionSection = $submissionSections->get($slug, []);

                return [
                    'slug' => $slug,
                    'order' => (int) ($section['order'] ?? 999),
                    'name' => $section['label'] ?? ($submissionSection['name'] ?? Str::headline($slug)),
                    'description' => $submissionSection['description'] ?? null,
                    'max' => (float) ($section['max'] ?? 0),
                    'subsections' => $section['subsections'] ?? [],
                ];
            })
            ->sortBy('order')
            ->values()
            ->all();
    }

    public function firstSectionSlug(): ?string
    {
        return $this->orderedSections()[0]['slug'] ?? null;
    }

    public function mergedSectionDefinitions(): array
    {
        $schemaSections = $this->rawSchema();

        return collect(config('utmcs.sections'))
            ->map(function (array $section) use ($schemaSections) {
                $sectionSlug = $section['slug'];
                $sectionSchema = $schemaSections[$sectionSlug] ?? null;
                $existingIndicators = collect($section['indicators'])
                    ->keyBy('key');

                $section['marking'] = [
                    'label' => $sectionSchema['label'] ?? $section['name'],
                    'max' => (float) ($sectionSchema['max'] ?? 0),
                    'order' => (int) ($sectionSchema['order'] ?? 999),
                ];

                $normalizedIndicators = $existingIndicators
                    ->map(function (array $indicator) use ($sectionSchema, $sectionSlug) {
                        $markingCode = $indicator['marking_code'] ?? $this->deriveMarkingCode($indicator['key']);
                        $indicator['marking_code'] = $markingCode;
                        $indicator['marking'] = $this->findMarkingForIndicator($sectionSchema ?? [], $sectionSlug, $indicator['key'], $markingCode);

                        return $indicator;
                    });

                foreach (($sectionSchema['indicators'] ?? []) as $schemaIndicatorKey => $schemaIndicator) {
                    if ($normalizedIndicators->has($schemaIndicatorKey)) {
                        continue;
                    }

                    $normalizedIndicators->put($schemaIndicatorKey, [
                        'key' => $schemaIndicatorKey,
                        'title' => $schemaIndicator['question'] ?? $schemaIndicatorKey,
                        'response_type' => 'marking_only',
                        'marking_code' => $schemaIndicator['code'] ?? null,
                        'source_indicator_keys' => $schemaIndicator['source_indicator_keys'] ?? [],
                        'marking' => $this->normalizeMarkingDefinition($schemaIndicator),
                    ]);
                }

                $section['indicators'] = $normalizedIndicators->values()->all();

                return $section;
            })
            ->all();
    }

    public function sectionPageViewModel(string $sectionSlug, Submission $submission, array $rubricSelections = []): array
    {
        $schemaSection = $this->rawSchema()[$sectionSlug] ?? null;
        abort_unless($schemaSection !== null, 404, "No marking schema found for section [{$sectionSlug}].");

        $submissionSection = collect(config('utmcs.sections'))->firstWhere('slug', $sectionSlug) ?? [];
        $indicatorDefinitions = collect($submissionSection['indicators'] ?? [])->keyBy('key');
        $indicatorKeyMap = $this->indicatorKeyMap();
        $subsections = [];

        foreach (($schemaSection['subsections'] ?? []) as $subsectionLabel => $indicators) {
            $subsectionItems = [];

            foreach ($indicators as $markingCode => $markingIndicator) {
                $normalizedMarking = $this->normalizeMarkingDefinition($markingIndicator);
                $normalizedCode = $this->normalizeMarkingCode($markingCode);
                $mapping = $indicatorKeyMap[$sectionSlug][$normalizedCode] ?? null;
                $indicatorKey = $markingIndicator['indicator_key'] ?? $mapping['indicator_key'] ?? null;
                $indicatorDef = $indicatorKey ? $indicatorDefinitions->get($indicatorKey) : null;
                $responseIndicator = $indicatorKey
                    ? $submission->indicators->firstWhere('indicator_key', $indicatorKey)
                    : null;
                $selection = $indicatorKey ? ($rubricSelections[$indicatorKey] ?? null) : null;
                $responseBundle = $this->buildResponseBundle(
                    $markingIndicator['source_indicator_keys'] ?? [],
                    $indicatorDefinitions,
                    $submission
                );

                $subsectionItems[] = [
                    'marking_code' => $normalizedMarking['code'] ?? $markingCode,
                    'indicator_key' => $indicatorKey,
                    'question' => $normalizedMarking['question'] ?? ($indicatorDef['title'] ?? $markingCode),
                    'max' => (float) ($normalizedMarking['max'] ?? 0),
                    'options' => $normalizedMarking['options'] ?? [],
                    'parts' => $normalizedMarking['parts'] ?? [],
                    'indicator_definition' => $indicatorDef,
                    'response_indicator' => $responseIndicator,
                    'response_bundle' => $responseBundle,
                    'selection' => $selection,
                ];
            }

            $subsections[] = [
                'label' => $subsectionLabel,
                'items' => $subsectionItems,
            ];
        }

        return [
            'slug' => $sectionSlug,
            'order' => (int) ($schemaSection['order'] ?? 999),
            'name' => $schemaSection['label'] ?? ($submissionSection['name'] ?? Str::headline($sectionSlug)),
            'description' => $submissionSection['description'] ?? null,
            'max' => (float) ($schemaSection['max'] ?? 0),
            'subsections' => $subsections,
        ];
    }

    public function validateSelectionsForSections(array $submittedSelections, array $sectionSlugs, bool $requireAll = false): array
    {
        $sectionDefinitions = $this->mergedSectionDefinitions();
        $targetSections = collect($sectionDefinitions)
            ->whereIn('slug', $sectionSlugs)
            ->values()
            ->all();

        return $this->validateSelections($submittedSelections, $targetSections, $requireAll);
    }

    public function evaluationSummary(array $rubricSelections, array $sectionDefinitions = []): array
    {
        $sectionDefinitions = $sectionDefinitions ?: $this->mergedSectionDefinitions();
        $sectionTotals = [];
        $totalScore = 0.0;
        $totalMax = 0.0;

        foreach ($sectionDefinitions as $section) {
            $sectionSlug = $section['slug'];
            $sectionScore = 0.0;
            $sectionMax = 0.0;
            $completedCount = 0;
            $totalCount = 0;

            foreach ($section['indicators'] as $indicator) {
                $marking = $indicator['marking'] ?? null;
                if (!$marking) {
                    continue;
                }

                $indicatorKey = $indicator['key'];
                $selected = $rubricSelections[$indicatorKey] ?? null;
                $score = (float) ($selected['score'] ?? 0);
                $max = (float) ($marking['max'] ?? 0);

                $sectionScore += $score;
                $sectionMax += $max;
                $totalCount++;

                if (($selected['completed'] ?? false) || (!empty($selected['marking_code']) && !isset($selected['completed']))) {
                    $completedCount++;
                }
            }

            $sectionTotals[$sectionSlug] = [
                'score' => round($sectionScore, 2),
                'max' => round($sectionMax, 2),
                'completed_count' => $completedCount,
                'total_count' => $totalCount,
            ];

            $totalScore += $sectionScore;
            $totalMax += $sectionMax;
        }

        return [
            'section_totals' => $sectionTotals,
            'total_score' => round($totalScore, 2),
            'max_score' => round($totalMax, 2),
            'completed_count' => collect($sectionTotals)->sum('completed_count'),
            'total_count' => collect($sectionTotals)->sum('total_count'),
        ];
    }

    public function validateSelections(array $submittedSelections, array $sectionDefinitions, bool $requireAll = false): array
    {
        $normalized = [];
        $errors = [];

        foreach ($sectionDefinitions as $section) {
            foreach ($section['indicators'] as $indicator) {
                $marking = $indicator['marking'] ?? null;
                if (!$marking) {
                    continue;
                }

                $indicatorKey = $indicator['key'];
                $selection = $submittedSelections[$indicatorKey] ?? null;
                $comment = is_array($selection) ? trim((string) ($selection['comment'] ?? '')) : '';
                $parts = $marking['parts'] ?? [];

                if (!empty($parts)) {
                    $normalizedParts = [];
                    $labels = [];
                    $score = 0.0;
                    $completed = true;
                    $hasAnySelection = false;
                    $hasPartErrors = false;
                    $hasZeroExclusionSelection = false;
                    $zeroExclusionLabel = null;
                    $missingPartErrors = [];

                    foreach ($parts as $part) {
                        $partKey = $part['key'];
                        $partSelection = is_array($selection) ? ($selection['parts'][$partKey] ?? []) : [];
                        $optionCode = trim((string) ($partSelection['option_code'] ?? ''));
                        $partLabels = [];
                        $partExtras = [];

                        if (!empty($part['options'])) {
                            if ($optionCode === '') {
                                if ($requireAll) {
                                    $missingPartErrors["rubrics.$indicatorKey.parts.$partKey.option_code"] = "Sila pilih markah untuk {$indicator['title']} ({$part['label']}).";
                                }
                                $completed = false;
                            } else {
                                $option = collect($part['options'])->firstWhere('code', $optionCode);
                                if (!$option) {
                                    $errors["rubrics.$indicatorKey.parts.$partKey.option_code"] = "Pilihan markah untuk {$indicator['title']} ({$part['label']}) tidak sah.";
                                    $hasPartErrors = true;
                                } else {
                                    $optionScore = (float) ($option['score'] ?? 0);
                                    $score += $optionScore;
                                    $hasAnySelection = true;
                                    $partLabels[] = ($part['label'] ? $part['label'] . ': ' : '') . ($option['label'] ?? $optionCode);
                                    if ($this->isZeroExclusionOption($option)) {
                                        $hasZeroExclusionSelection = true;
                                        $zeroExclusionLabel = ($part['label'] ? $part['label'] . ': ' : '') . ($option['label'] ?? $optionCode);
                                    }
                                }
                            }
                        }

                        foreach (($part['extras'] ?? []) as $extra) {
                            $extraSelected = filter_var($partSelection['extras'][$extra['key']] ?? false, FILTER_VALIDATE_BOOLEAN);
                            $partExtras[$extra['key']] = $extraSelected;
                            if ($extraSelected) {
                                $score += (float) ($extra['score'] ?? 0);
                                $hasAnySelection = true;
                                $partLabels[] = ($part['label'] ? $part['label'] . ': ' : '') . ($extra['label'] ?? $extra['key']);
                            }
                        }

                        $normalizedParts[$partKey] = [
                            'option_code' => $optionCode !== '' ? $optionCode : null,
                            'extras' => $partExtras,
                        ];

                        if (!empty($partLabels)) {
                            $labels = array_merge($labels, $partLabels);
                        }
                    }

                    if (!$hasAnySelection && !$requireAll) {
                        continue;
                    }

                    if ($hasZeroExclusionSelection && !$hasPartErrors) {
                        $score = 0.0;
                        $labels = [$zeroExclusionLabel];
                        $completed = true;
                    } elseif ($requireAll && !empty($missingPartErrors)) {
                        $errors = array_merge($errors, $missingPartErrors);
                    }

                    $normalized[$indicatorKey] = [
                        'marking_code' => null,
                        'selected_label' => implode('; ', $labels),
                        'score' => round($score, 2),
                        'comment' => $comment,
                        'parts' => $normalizedParts,
                        'completed' => $completed && !$hasPartErrors,
                    ];

                    continue;
                }

                $selectedCode = is_array($selection) ? trim((string) ($selection['marking_code'] ?? $selection['rubric_code'] ?? '')) : '';

                if ($selectedCode === '') {
                    if ($requireAll) {
                        $errors["rubrics.$indicatorKey.marking_code"] = "Sila pilih rubrik untuk {$indicator['title']}.";
                    }
                    continue;
                }

                $option = collect($marking['options'] ?? [])
                    ->firstWhere('code', $selectedCode);

                if (!$option) {
                    $errors["rubrics.$indicatorKey.marking_code"] = "Pilihan rubrik untuk {$indicator['title']} tidak sah.";
                    continue;
                }

                $score = (float) ($option['score'] ?? 0);
                $max = (float) ($marking['max'] ?? 0);

                if ($score < 0 || $score > $max) {
                    $errors["rubrics.$indicatorKey.marking_code"] = "Skor untuk {$indicator['title']} berada di luar julat.";
                    continue;
                }

                $normalized[$indicatorKey] = [
                    'marking_code' => $selectedCode,
                    'selected_label' => $option['label'] ?? $selectedCode,
                    'score' => round($score, 2),
                    'comment' => $comment,
                    'completed' => true,
                ];
            }
        }

        return [$normalized, $errors];
    }

    protected function isZeroExclusionOption(array $option): bool
    {
        $label = Str::lower(trim((string) ($option['label'] ?? '')));
        $score = (float) ($option['score'] ?? 0);

        return $score === 0.0 && preg_match('/^(tidak|tiada)\b/u', $label) === 1;
    }

    public function deriveMarkingCode(string $indicatorKey): ?string
    {
        $tail = Str::after($indicatorKey, '_');
        $parts = explode('_', $tail);
        if (count($parts) < 2) {
            return null;
        }

        $numericParts = [];
        $suffix = null;

        foreach ($parts as $part) {
            if (ctype_digit($part)) {
                $numericParts[] = ltrim($part, '0') === '' ? '0' : (string) ((int) $part);
                continue;
            }

            if (preg_match('/^(a|b|c|d|i|ii|iii|iv|v)$/i', $part)) {
                $suffix = strtolower($part);
            }
        }

        if (empty($numericParts)) {
            return null;
        }

        $code = implode('.', $numericParts);

        return $suffix ? "{$code}({$suffix})" : $code;
    }

    public function normalizeMarkingCode(string $code): string
    {
        $code = trim($code);
        $code = preg_replace('/\s+/', '', $code) ?? $code;
        $code = str_replace(['（', '）'], ['(', ')'], $code);

        return strtolower($code);
    }

    public function indicatorKeyMap(): array
    {
        $map = [];

        foreach (config('utmcs.sections', []) as $section) {
            foreach ($section['indicators'] as $indicator) {
                $code = $indicator['marking_code'] ?? $this->deriveMarkingCode($indicator['key']);
                if (!$code) {
                    continue;
                }

                $map[$section['slug']][$this->normalizeMarkingCode($code)] = [
                    'section_slug' => $section['slug'],
                    'indicator_key' => $indicator['key'],
                    'title' => $indicator['title'],
                ];
            }
        }

        return $map;
    }

    public function findIndicatorKey(string $sectionSlug, string $markingCode): ?string
    {
        return $this->indicatorKeyMap()[$sectionSlug][$this->normalizeMarkingCode($markingCode)]['indicator_key'] ?? null;
    }

    protected function findMarkingForIndicator(array $sectionSchema, string $sectionSlug, string $indicatorKey, ?string $markingCode): ?array
    {
        if (isset($sectionSchema['indicators'][$indicatorKey])) {
            return $this->normalizeMarkingDefinition($sectionSchema['indicators'][$indicatorKey]);
        }

        if (!$markingCode) {
            return null;
        }

        $normalizedCode = $this->normalizeMarkingCode($markingCode);

        foreach (($sectionSchema['subsections'] ?? []) as $subsection) {
            foreach ($subsection as $subsectionCode => $definition) {
                if ($this->normalizeMarkingCode($subsectionCode) === $normalizedCode) {
                    return $this->normalizeMarkingDefinition($definition);
                }
            }
        }

        $marking = $sectionSchema['marking_code_map'][$normalizedCode] ?? null;

        return $this->normalizeMarkingDefinition($marking);
    }

    protected function normalizeMarkingDefinition(?array $marking): ?array
    {
        if (!$marking) {
            return null;
        }

        if (isset($marking['parts'])) {
            return $marking;
        }

        $marking['parts'] = $this->buildMarkingParts($marking);

        return $marking;
    }

    protected function buildResponseBundle(array $sourceIndicatorKeys, $indicatorDefinitions, Submission $submission): array
    {
        if (empty($sourceIndicatorKeys)) {
            return [];
        }

        return collect($sourceIndicatorKeys)
            ->map(function (string $indicatorKey) use ($indicatorDefinitions, $submission) {
                $indicatorDef = $indicatorDefinitions->get($indicatorKey);
                $indicator = $submission->indicators->firstWhere('indicator_key', $indicatorKey);

                return [
                    'indicator_key' => $indicatorKey,
                    'indicator_definition' => $indicatorDef,
                    'response_indicator' => $indicator,
                ];
            })
            ->filter(fn (array $item) => $item['indicator_definition'] || $item['response_indicator'])
            ->values()
            ->all();
    }

    protected function buildMarkingParts(array $marking): array
    {
        $options = $marking['options'] ?? [];
        if (empty($options)) {
            return [];
        }

        $standalone = [];
        $parts = [];
        $currentGroupIndex = null;

        foreach ($options as $index => $option) {
            $label = (string) ($option['label'] ?? '');
            if (preg_match('/^(.*?)\s*-\s*(.*?)$/', $label, $matches)) {
                $groupLabel = trim($matches[1]);
                $groupOption = $option;
                $groupOption['label'] = trim($matches[2]);
                if ($currentGroupIndex !== null && ($parts[$currentGroupIndex]['label'] ?? null) === $groupLabel) {
                    $parts[$currentGroupIndex]['options'][] = $groupOption;
                } else {
                    $parts[] = [
                        'key' => Str::slug($groupLabel, '_'),
                        'label' => $groupLabel,
                        'options' => [$groupOption],
                        'extras' => [],
                    ];
                    $currentGroupIndex = count($parts) - 1;
                }
                continue;
            }

            if ($currentGroupIndex !== null) {
                $nextLabel = (string) ($options[$index + 1]['label'] ?? '');

                if (
                    preg_match('/^penerangan$/i', trim($label))
                    && $nextLabel === ''
                    && count($parts) > 1
                ) {
                    $standalone[] = $option;
                    continue;
                }

                $parts[$currentGroupIndex]['options'][] = $option;
                continue;
            }

            $standalone[] = $option;
        }

        $parts = array_map(function (array $part) {
            [$baseOptions, $extras] = $this->splitPartOptions($part['options']);
            $part['options'] = $baseOptions;
            $part['extras'] = $extras;

            return $part;
        }, $parts);

        if (!empty($standalone)) {
            [$baseOptions, $extras] = $this->splitPartOptions($standalone);
            if (!empty($parts) || !empty($extras)) {
                $parts[] = [
                    'key' => empty($parts) ? 'main' : 'additional',
                    'label' => empty($parts) ? 'Pilihan' : 'Pilihan tambahan',
                    'options' => $baseOptions,
                    'extras' => $extras,
                ];
            }
        }

        return $parts;
    }

    protected function splitPartOptions(array $options): array
    {
        $extras = [];
        $baseOptions = [];

        foreach ($options as $option) {
            $label = trim((string) ($option['label'] ?? ''));
            if (preg_match('/^penerangan$/i', $label)) {
                $extras[] = [
                    'key' => Str::slug($label . '_' . ($option['code'] ?? ''), '_'),
                    'label' => $label,
                    'score' => (float) ($option['score'] ?? 0),
                    'code' => $option['code'] ?? null,
                ];
                continue;
            }

            $baseOptions[] = $option;
        }

        return [$baseOptions, $extras];
    }
}
