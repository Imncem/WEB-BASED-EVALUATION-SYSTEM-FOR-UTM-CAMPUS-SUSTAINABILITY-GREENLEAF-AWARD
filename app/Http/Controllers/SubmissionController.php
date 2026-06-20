<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Evidence;
use App\Models\Indicator;
use App\Models\Section;
use App\Models\Submission;
use App\Models\SubmissionEvaluatorAssignment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class SubmissionController extends Controller
{
    protected function currentUser(): ?User
    {
        return auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->currentUser();
        $this->authorize('viewAny', Submission::class);
        $query = Submission::with('user')->latest();

        if ($user && $user->roleValue() === UserRole::Ptj->value) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('date')) {
            $query->whereDate('submitted_at', $request->input('date'));
        }

        if ($request->filled('year')) {
            $query->whereYear('submitted_at', $request->input('year'));
        }

        if ($request->filled('ptj')) {
            $search = $request->input('ptj');
            $query->where('ptj_name', 'like', '%' . $search . '%');
        }

        if ($request->filled('faculty')) {
            $faculty = $request->input('faculty');
            $query->where('ptj_name', 'like', '%' . $faculty . '%');
        }

        $submissions = $query->paginate(10)->withQueryString();

        $availableYears = Submission::query()
            ->whereNotNull('submitted_at')
            ->pluck('submitted_at')
            ->map(fn ($submittedAt) => $submittedAt?->format('Y'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $availableFaculties = Submission::query()
            ->whereNotNull('ptj_name')
            ->orderBy('ptj_name')
            ->pluck('ptj_name')
            ->unique()
            ->values();

        return view('submissions.index', [
            'submissions' => $submissions,
            'user' => $user,
            'filters' => $request->only(['date', 'ptj', 'year', 'faculty']),
            'availableYears' => $availableYears,
            'availableFaculties' => $availableFaculties,
        ]);
    }

    public function create()
    {
        $user = $this->currentUser();
        if ($user) {
            $this->authorize('create', Submission::class);
        }

        $sections = $this->syncSections();

        return view('submissions.form', [
            'submission' => new Submission(),
            'sections' => $sections,
            'sdgTags' => config('utmcs.sdg_tags'),
            'sectionDefinitions' => config('utmcs.sections'),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $user = $this->currentUser();
        if ($user) {
            $this->authorize('create', Submission::class);
        }

        $validated = $this->baseValidation($request);

        $submission = DB::transaction(function () use ($validated, $request, $user) {
            $submission = Submission::create([
                'user_id' => $user?->id,
                'status' => $validated['status'],
                'ptj_name' => $validated['ptj_name'],
                'dean_name' => $validated['dean_name'] ?? null,
                'vot_number' => $validated['vot_number'] ?? null,
                'faculty_details' => $validated['faculty_details'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'submitted_at' => $validated['status'] === 'submitted' ? now() : null,
            ]);

            $this->saveIndicators($submission, $request);

            return $submission;
        });

        return redirect()
            ->route('submissions.edit', $submission)
            ->with('success', 'Submission saved.');
    }

    public function show(Submission $submission)
    {
        $this->authorize('view', $submission);

        $user = $this->currentUser();
        $submission->load([
            'indicators.evidence',
            'evaluationScores',
            'user',
            'evaluatorAssignments.evaluator',
            'submissionEvaluations.evaluator',
        ]);
        $sections = $this->syncSections();

        $availableEvaluators = collect();
        $activeAssignment = null;

        if ($user && $user->roleValue() === UserRole::Admin->value) {
            $activeAssignment = $submission->evaluatorAssignments
                ->first(function ($assignment) {
                    return in_array($assignment->status, [
                        SubmissionEvaluatorAssignment::STATUS_ASSIGNED,
                        SubmissionEvaluatorAssignment::STATUS_ACCEPTED,
                    ], true);
                });

            $availableEvaluators = User::query()
                ->where('role', UserRole::Evaluator->value)
                ->where('is_available', true)
                ->whereColumn('current_assignments', '<', 'max_assignments')
                ->orderBy('name')
                ->get();
        }

        return view('submissions.show', [
            'submission' => $submission,
            'sections' => $sections,
            'sectionDefinitions' => config('utmcs.sections'),
            'availableEvaluators' => $availableEvaluators,
            'activeAssignment' => $activeAssignment,
            'currentUser' => $user,
            'submittedEvaluation' => $submission->submissionEvaluations
                ->where('status', 'submitted')
                ->sortByDesc('submitted_at')
                ->first(),
        ]);
    }

    public function preview(string $submission)
    {
        try {
            $submission = Submission::query()
                ->with(['indicators.evidence', 'evaluationScores', 'user', 'submissionEvaluations.evaluator'])
                ->find($submission);
        } catch (Throwable $exception) {
            report($exception);

            return response()->view('submissions.report-error', [
                'message' => 'Unable to retrieve data',
            ], 503);
        }

        if (!$submission) {
            return response()->view('submissions.report-error', [
                'message' => 'No report available',
            ], 404);
        }

        $this->authorize('view', $submission);
        $user = $this->currentUser();

        try {
            $sections = $this->syncSections();
        } catch (Throwable $exception) {
            report($exception);

            return response()->view('submissions.report-error', [
                'message' => 'Unable to retrieve data',
            ], 503);
        }

        return view('submissions.preview', [
            'submission' => $submission,
            'sections' => $sections,
            'sectionDefinitions' => config('utmcs.sections'),
            'currentUser' => $user,
            'submittedEvaluation' => $submission->submissionEvaluations
                ->where('status', 'submitted')
                ->sortByDesc('submitted_at')
                ->first(),
        ]);
    }

    public function downloadReport(string $submission)
    {
        try {
            $submission = Submission::query()
                ->with(['submissionEvaluations.evaluator'])
                ->find($submission);
        } catch (Throwable $exception) {
            report($exception);

            return response()->view('submissions.report-error', [
                'message' => 'Unable to download file',
            ], 503);
        }

        if (!$submission) {
            return response()->view('submissions.report-error', [
                'message' => 'No report available',
            ], 404);
        }

        try {
            $this->authorize('view', $submission);
            $sections = $this->syncSections();
            $submittedEvaluation = $submission->submissionEvaluations
                ->where('status', 'submitted')
                ->sortByDesc('submitted_at')
                ->first();

            $pdf = $this->buildReportPdf($submission, $sections, $submittedEvaluation);
        } catch (AuthorizationException $exception) {
            return response()->view('submissions.report-error', [
                'message' => 'Unable to download file',
            ], 403);
        } catch (Throwable $exception) {
            report($exception);

            return response()->view('submissions.report-error', [
                'message' => 'Unable to download file',
            ], 503);
        }

        $filename = 'evaluation-report-' . Str::slug($submission->ptj_name ?: 'submission-' . $submission->id) . '.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function edit(Submission $submission)
    {
        $this->authorize('update', $submission);
        $submission->load(['indicators.evidence']);
        $sections = $this->syncSections();

        return view('submissions.form', [
            'submission' => $submission,
            'sections' => $sections,
            'sdgTags' => config('utmcs.sdg_tags'),
            'sectionDefinitions' => config('utmcs.sections'),
            'mode' => 'edit',
            'indicatorMap' => $submission->indicators->keyBy('indicator_key'),
        ]);
    }

    public function update(Request $request, Submission $submission)
    {
        $this->authorize('update', $submission);

        $validated = $this->baseValidation($request);

        DB::transaction(function () use ($validated, $submission, $request) {
            $submission->update([
                'status' => $validated['status'],
                'ptj_name' => $validated['ptj_name'],
                'dean_name' => $validated['dean_name'] ?? null,
                'vot_number' => $validated['vot_number'] ?? null,
                'faculty_details' => $validated['faculty_details'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'submitted_at' => $validated['status'] === 'submitted' ? now() : $submission->submitted_at,
            ]);

            $this->saveIndicators($submission, $request);
        });

        return redirect()
            ->route('submissions.show', $submission)
            ->with('success', 'Submission updated.');
    }

    public function destroy(Submission $submission)
    {
        $this->authorize('delete', $submission);
        $submission->delete();

        return redirect()->route('submissions.index')->with('success', 'Submission removed.');
    }

    protected function baseValidation(Request $request): array
    {
        return $request->validate([
            'ptj_name' => ['required', 'string', 'max:255'],
            'dean_name' => ['nullable', 'string', 'max:255'],
            'vot_number' => ['nullable', 'string', 'max:100'],
            'faculty_details' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,submitted'],
            'sections.*.indicators.*.evidence.*' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'sections.*.indicators.*.evidence_url' => ['nullable'],
            'sections.*.indicators.*.evidence_url.*' => ['nullable', 'url'],
            'sections.*.indicators.*.evidence_items' => ['nullable', 'array'],
            'sections.*.indicators.*.evidence_items.*.url' => ['nullable', 'url'],
            'sections.*.indicators.*.evidence_items.*.description' => ['nullable', 'string'],
            'sections.*.indicators.*.group_evidence' => ['nullable', 'array'],
            'sections.*.indicators.*.group_evidence.*' => ['nullable', 'array'],
            'sections.*.indicators.*.group_evidence.*.*.url' => ['nullable', 'url'],
            'sections.*.indicators.*.group_evidence.*.*.description' => ['nullable', 'string'],
            'sections.*.indicators.*.response' => ['nullable', 'string'],
            'sections.*.indicators.*.items' => ['nullable', 'array'],
            'sections.*.indicators.*.items.*.text' => ['nullable', 'string'],
            'sections.*.indicators.*.items.*.url' => ['nullable', 'url'],
            'sections.*.indicators.*.items.*.description' => ['nullable', 'string'],
            'sections.*.indicators.*.items.*.evidence' => ['nullable', 'array'],
            'sections.*.indicators.*.items.*.evidence.*' => ['nullable', 'url'],
            'sections.*.indicators.*.items.*.*.text' => ['nullable', 'string'],
            'sections.*.indicators.*.items.*.*.url' => ['nullable', 'url'],
            'sections.*.indicators.*.items.*.*.description' => ['nullable', 'string'],
            'sections.*.indicators.*.items.*.*.evidence' => ['nullable', 'array'],
            'sections.*.indicators.*.items.*.*.evidence.*' => ['nullable', 'url'],
            'sections.*.indicators.*.items.*.year' => ['nullable', 'string'],
            'sections.*.indicators.*.items.*.value' => ['nullable', 'string'],
            'sections.*.indicators.*.items.current_year' => ['nullable', 'string'],
            'sections.*.indicators.*.items.current_kwh' => ['nullable', 'string'],
            'sections.*.indicators.*.items.previous_year' => ['nullable', 'string'],
            'sections.*.indicators.*.items.previous_kwh' => ['nullable', 'string'],
            'sections.*.indicators.*.items.saving_kwh' => ['nullable', 'string'],
        ]);
    }

    protected function saveIndicators(Submission $submission, Request $request): void
    {
        $definitions = collect(config('utmcs.sections'));

        $definitions->each(function (array $sectionDef, int $order) use ($submission, $request) {
            $section = Section::updateOrCreate(
                ['slug' => $sectionDef['slug']],
                [
                    'name' => $sectionDef['name'],
                    'description' => $sectionDef['description'] ?? null,
                    'max_score' => $sectionDef['max_score'] ?? null,
                    'sort_order' => $order,
                ]
            );

            $indicatorInputs = $request->input("sections.{$sectionDef['slug']}.indicators", []);

            foreach ($sectionDef['indicators'] as $index => $indicatorDef) {
                $input = $indicatorInputs[$indicatorDef['key']] ?? [];
                $items = null;
                if (isset($input['items']) && is_array($input['items'])) {
                    if ($indicatorDef['response_type'] === 'list_group') {
                        $groupedItems = [];
                        foreach ($input['items'] as $groupKey => $groupItems) {
                            if (!is_array($groupItems)) {
                                continue;
                            }
                            $groupEntries = [];
                            foreach ($groupItems as $groupEntry) {
                                if (is_array($groupEntry)) {
                                    $text = $groupEntry['text'] ?? null;
                                    $evidence = $groupEntry['evidence'] ?? null;
                                    $url = $groupEntry['url'] ?? null;
                                    $description = $groupEntry['description'] ?? null;
                                    $evidence = is_array($evidence) ? array_values(array_filter($evidence)) : ($url ? [$url] : []);
                                    if (!$text && empty($evidence) && !$description) {
                                        continue;
                                    }
                                    $groupEntries[] = [
                                        'text' => $text,
                                        'evidence' => $evidence,
                                        'description' => $description,
                                    ];
                                } elseif (!empty($groupEntry)) {
                                    $groupEntries[] = [
                                        'text' => $groupEntry,
                                        'evidence' => [],
                                        'description' => null,
                                    ];
                                }
                            }
                            if (!empty($groupEntries)) {
                                $groupedItems[$groupKey] = $groupEntries;
                            }
                        }
                        $items = !empty($groupedItems) ? $groupedItems : null;
                    } elseif ($indicatorDef['response_type'] === 'entry_evidence') {
                        $entryItems = [];
                        foreach ($input['items'] as $entry) {
                            if (!is_array($entry)) {
                                continue;
                            }
                            $text = $entry['text'] ?? null;
                            $evidence = $entry['evidence'] ?? null;
                            $url = $entry['url'] ?? null;
                            $description = $entry['description'] ?? null;
                            $evidence = is_array($evidence) ? array_values(array_filter($evidence)) : ($url ? [$url] : []);
                            if (!$text && empty($evidence) && !$description) {
                                continue;
                            }
                            $entryItems[] = [
                                'text' => $text,
                                'evidence' => $evidence,
                                'description' => $description,
                            ];
                        }
                        $items = !empty($entryItems) ? $entryItems : null;
                    } elseif ($indicatorDef['response_type'] === 'year_kwh_list') {
                        $yearItems = [];
                        foreach ($input['items'] as $entry) {
                            if (!is_array($entry)) {
                                continue;
                            }
                            $year = $entry['year'] ?? null;
                            $value = $entry['value'] ?? null;
                            $evidence = $entry['evidence'] ?? null;
                            $description = $entry['description'] ?? null;
                            $evidence = is_array($evidence) ? array_values(array_filter($evidence)) : [];
                            if (!$year && !$value && empty($evidence) && !$description) {
                                continue;
                            }
                            $yearItems[] = [
                                'year' => $year,
                                'value' => $value,
                                'evidence' => $evidence,
                                'description' => $description,
                            ];
                        }
                        $items = !empty($yearItems) ? $yearItems : null;
                    } elseif ($indicatorDef['response_type'] === 'energy_saving_calc') {
                        $currentYear = $input['items']['current_year'] ?? null;
                        $currentKwh = $input['items']['current_kwh'] ?? null;
                        $previousYear = $input['items']['previous_year'] ?? null;
                        $previousKwh = $input['items']['previous_kwh'] ?? null;
                        $savingKwh = $input['items']['saving_kwh'] ?? null;
                        if ($currentYear || $currentKwh || $previousYear || $previousKwh || $savingKwh) {
                            $items = [
                                'current_year' => $currentYear,
                                'current_kwh' => $currentKwh,
                                'previous_year' => $previousYear,
                                'previous_kwh' => $previousKwh,
                                'saving_kwh' => $savingKwh,
                            ];
                        } else {
                            $items = null;
                        }
                    } else {
                        $entryItems = [];
                        foreach ($input['items'] as $entry) {
                            if (is_array($entry)) {
                                $text = $entry['text'] ?? null;
                                $evidence = $entry['evidence'] ?? null;
                                $url = $entry['url'] ?? null;
                                $description = $entry['description'] ?? null;
                                $evidence = is_array($evidence) ? array_values(array_filter($evidence)) : ($url ? [$url] : []);
                                if (!$text && empty($evidence) && !$description) {
                                    continue;
                                }
                                $entryItems[] = [
                                    'text' => $text,
                                    'evidence' => $evidence,
                                    'description' => $description,
                                ];
                            } elseif (!empty($entry)) {
                                $entryItems[] = [
                                    'text' => $entry,
                                    'evidence' => [],
                                    'description' => null,
                                ];
                            }
                        }
                        $items = !empty($entryItems) ? $entryItems : null;
                    }
                }

                $indicator = Indicator::updateOrCreate(
                    [
                        'submission_id' => $submission->id,
                        'indicator_key' => $indicatorDef['key'],
                    ],
                    [
                        'section_id' => $section->id,
                        'title' => $indicatorDef['title'],
                        'response_type' => $indicatorDef['response_type'],
                        'response' => $input['response'] ?? null,
                        'items' => $items,
                        'sdg_tag' => $input['sdg_tag'] ?? null,
                        'comment' => $input['comment'] ?? null,
                        'max_score' => $indicatorDef['max_score'] ?? null,
                        'sort_order' => $index,
                    ]
                );

                $this->storeEvidence($indicator, $request, $sectionDef['slug'], $indicatorDef['key'], $submission->user_id);
            }
        });
    }

    protected function storeEvidence(Indicator $indicator, Request $request, string $sectionSlug, string $indicatorKey, ?int $userId): void
    {
        $filesKey = "sections.$sectionSlug.indicators.$indicatorKey.evidence";
        if ($request->hasFile($filesKey)) {
            foreach ($request->file($filesKey) as $file) {
                $path = $file->store('evidence', 'public');
                $indicator->evidence()->create([
                    'submission_id' => $indicator->submission_id,
                    'uploaded_by' => $userId,
                    'filename' => $file->getClientOriginalName(),
                    'path' => $path,
                    'mime_type' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                    'evidence_type' => 'pdf',
                ]);
            }
        }

        $groupEvidence = $request->input("sections.$sectionSlug.indicators.$indicatorKey.group_evidence");
        if (is_array($groupEvidence)) {
            foreach ($groupEvidence as $groupKey => $groupItems) {
                if (!is_array($groupItems)) {
                    continue;
                }
                foreach ($groupItems as $item) {
                    $url = $item['url'] ?? null;
                    $description = $item['description'] ?? null;
                    if (!$url && !$description) {
                        continue;
                    }
                    $storedDescription = '[group:' . $groupKey . ']';
                    if ($description) {
                        $storedDescription .= ' ' . $description;
                    }
                    $indicator->evidence()->create([
                        'submission_id' => $indicator->submission_id,
                        'uploaded_by' => $userId,
                        'filename' => 'link',
                        'path' => null,
                        'url' => $url,
                        'mime_type' => null,
                        'size' => null,
                        'evidence_type' => 'url',
                        'description' => $storedDescription,
                    ]);
                }
            }
            return;
        }

        $items = $request->input("sections.$sectionSlug.indicators.$indicatorKey.evidence_items");
        if (is_array($items)) {
            foreach ($items as $item) {
                $url = $item['url'] ?? null;
                $description = $item['description'] ?? null;
                if (!$url && !$description) {
                    continue;
                }
                $indicator->evidence()->create([
                    'submission_id' => $indicator->submission_id,
                    'uploaded_by' => $userId,
                    'filename' => 'link',
                    'path' => null,
                    'url' => $url,
                    'mime_type' => null,
                    'size' => null,
                    'evidence_type' => 'url',
                    'description' => $description,
                ]);
            }
            return;
        }

        $urls = $request->input("sections.$sectionSlug.indicators.$indicatorKey.evidence_url");
        if (is_array($urls)) {
            foreach (array_filter($urls) as $url) {
                $indicator->evidence()->create([
                    'submission_id' => $indicator->submission_id,
                    'uploaded_by' => $userId,
                    'filename' => 'link',
                    'path' => null,
                    'url' => $url,
                    'mime_type' => null,
                    'size' => null,
                    'evidence_type' => 'url',
                ]);
            }
        } elseif ($urls) {
            $indicator->evidence()->create([
                'submission_id' => $indicator->submission_id,
                'uploaded_by' => $userId,
                'filename' => 'link',
                'path' => null,
                'url' => $urls,
                'mime_type' => null,
                'size' => null,
                'evidence_type' => 'url',
            ]);
        }
    }

    protected function syncSections(): Collection
    {
        return collect(config('utmcs.sections'))->map(function (array $section, int $index) {
            return Section::updateOrCreate(
                ['slug' => $section['slug']],
                [
                    'name' => $section['name'],
                    'description' => $section['description'] ?? null,
                    'max_score' => $section['max_score'] ?? null,
                    'sort_order' => $index,
                ]
            );
        });
    }

    protected function buildReportPdf(Submission $submission, Collection $sections, mixed $submittedEvaluation): string
    {
        $lines = [
            'Evaluation Report',
            'PTJ: ' . ($submission->ptj_name ?: 'N/A'),
            'Dekan: ' . ($submission->dean_name ?: '-'),
            'VOT: ' . ($submission->vot_number ?: '-'),
            'Butiran: ' . ($submission->faculty_details ?: '-'),
            '',
        ];

        if ($submittedEvaluation) {
            $lines[] = 'Evaluation Summary';
            $lines[] = 'Overall: '
                . number_format((float) $submittedEvaluation->total_score, 2)
                . ' / '
                . number_format((float) $submittedEvaluation->max_score, 2);

            foreach (($submittedEvaluation->section_totals ?? []) as $sectionSlug => $sectionTotal) {
                $sectionName = optional($sections->firstWhere('slug', $sectionSlug))->name ?? $sectionSlug;
                $lines[] = $sectionName . ': '
                    . number_format((float) ($sectionTotal['score'] ?? 0), 2)
                    . ' / '
                    . number_format((float) ($sectionTotal['max'] ?? 0), 2);
            }
        } else {
            $lines[] = 'No submitted evaluation summary available.';
        }

        $textCommands = ['BT', '/F1 12 Tf', '50 780 Td', '14 TL'];
        foreach ($lines as $index => $line) {
            if ($index > 0) {
                $textCommands[] = 'T*';
            }
            $textCommands[] = '(' . $this->escapePdfText($line) . ') Tj';
        }
        $textCommands[] = 'ET';

        return $this->buildSimplePdf(implode("\n", $textCommands));
    }

    protected function buildSimplePdf(string $contentStream): string
    {
        $objects = [
            "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>\nendobj\n",
            "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
            "5 0 obj\n<< /Length " . strlen($contentStream) . " >>\nstream\n" . $contentStream . "\nendstream\nendobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object;
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n" . $xrefOffset . "\n%%EOF\n";

        return $pdf;
    }

    protected function escapePdfText(string $text): string
    {
        $text = str_replace(["\\", "(", ")", "\r", "\n"], ["\\\\", "\\(", "\\)", " ", " "], $text);

        return mb_convert_encoding($text, 'Windows-1252', 'UTF-8');
    }
}
