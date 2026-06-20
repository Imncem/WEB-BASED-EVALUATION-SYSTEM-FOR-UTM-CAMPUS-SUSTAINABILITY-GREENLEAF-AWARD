<?php

namespace App\Console\Commands;

use App\Services\UtmcsMarkingSchemaService;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ImportUtmcsMarkingSchema extends Command
{
    protected $signature = 'utmcs:import-marking-schema {path? : Path to the rubric Excel file}';

    protected $description = 'Import UTMCS marking rubric from Excel into config/utmcs_marking.php';

    public function handle(UtmcsMarkingSchemaService $schemaService): int
    {
        $path = $this->argument('path') ?: base_path('Perincian-markah-FAKULTI-DONE (1).xlsx');
        if (!is_file($path)) {
            $this->error("Excel file not found: {$path}");

            return self::FAILURE;
        }

        $keyMap = $schemaService->indicatorKeyMap();
        $spreadsheet = IOFactory::load($path);
        $result = ['sections' => [
            'profil' => $this->buildProfileSection(),
        ]];

        foreach ($spreadsheet->getWorksheetIterator() as $sheet) {
            $sectionMeta = $this->mapSheet($sheet->getTitle());
            if (!$sectionMeta) {
                continue;
            }

            $section = $this->extractSheet($sheet, $sectionMeta, $keyMap, $schemaService);
            if (!$section) {
                continue;
            }

            $result['sections'][$sectionMeta['slug']] = $section;
        }

        $output = '<?php' . PHP_EOL . PHP_EOL . 'return ' . var_export($result, true) . ';' . PHP_EOL;
        file_put_contents(config_path('utmcs_marking.php'), $output);

        $this->info('Marking schema imported to config/utmcs_marking.php');

        return self::SUCCESS;
    }

    protected function extractSheet(
        Worksheet $sheet,
        array $sectionMeta,
        array $keyMap,
        UtmcsMarkingSchemaService $schemaService
    ): ?array {
        $rows = $sheet->toArray(null, true, true, false);
        if (empty($rows)) {
            return null;
        }

        [$headerRowIndex, $headerMap] = $this->resolveHeaderMap($rows);
        if ($headerRowIndex === null) {
            $this->warn("Unable to resolve rubric columns for sheet {$sheet->getTitle()}");

            return null;
        }

        $subsections = [];
        $currentSubsection = $sectionMeta['label'];
        $currentIndicatorKey = null;
        $currentIndicatorCode = null;
        $currentIndicatorBaseCode = null;
        $currentRubricPrimaryLabel = null;
        $sectionMax = 0.0;
        $flatIndicators = [];
        $markingCodeMap = [];

        for ($index = $headerRowIndex + 1; $index < count($rows); $index++) {
            $row = $rows[$index];

            $bil = trim((string) ($row[$headerMap['bil']] ?? ''));
            $codeSuffix = trim((string) ($row[$headerMap['code_suffix']] ?? ''));
            $indicatorText = trim((string) ($row[$headerMap['indikator']] ?? ''));
            $rubricLabel = $this->resolveRubricLabel($row, $headerMap, $currentRubricPrimaryLabel);
            $rubricScoreRaw = trim((string) ($row[$headerMap['rubric_score']] ?? ''));
            $maxRaw = trim((string) ($row[$headerMap['max_score']] ?? ''));

            if ($this->isSubsectionLabel($indicatorText, $bil, $rubricLabel, $rubricScoreRaw)) {
                $currentSubsection = $bil !== '' ? $bil : $indicatorText;
                $currentIndicatorKey = null;
                $currentIndicatorCode = null;
                $currentIndicatorBaseCode = null;
                $currentRubricPrimaryLabel = null;
                $subsections[$currentSubsection] ??= [];
                continue;
            }

            $resolvedCode = $this->resolveIndicatorCode($bil, $codeSuffix, $currentIndicatorBaseCode);

            if ($resolvedCode !== null) {
                $normalizedCode = $schemaService->normalizeMarkingCode($this->normalizeIndicatorCode($resolvedCode));
                $mapped = $keyMap[$sectionMeta['slug']][$normalizedCode] ?? null;
                if (!$mapped) {
                    $currentIndicatorKey = null;
                    $currentIndicatorCode = null;
                    $currentIndicatorBaseCode = $this->isIndicatorCode($bil) ? $this->normalizeIndicatorCode($bil) : $currentIndicatorBaseCode;
                    $currentRubricPrimaryLabel = null;
                    continue;
                }

                $currentIndicatorKey = $mapped['indicator_key'];
                $currentIndicatorCode = $this->normalizeIndicatorCode($resolvedCode);
                $currentIndicatorBaseCode = $this->isIndicatorCode($bil) ? $this->normalizeIndicatorCode($bil) : $currentIndicatorBaseCode;
                $currentRubricPrimaryLabel = null;
                $sectionMax += $this->toNumeric($maxRaw);

                $indicator = [
                    'code' => $currentIndicatorCode,
                    'question' => $indicatorText ?: $mapped['title'],
                    'max' => $this->toNumeric($maxRaw),
                    'options' => [],
                ];

                if ($rubricLabel !== '' || $rubricScoreRaw !== '') {
                    $indicator['options'][] = $this->buildOption($currentIndicatorKey, $rubricLabel, $rubricScoreRaw, 1);
                }

                $subsections[$currentSubsection] ??= [];
                $subsections[$currentSubsection][$currentIndicatorCode] = $indicator;
                $flatIndicators[$currentIndicatorKey] = $indicator;
                $markingCodeMap[$normalizedCode] = $indicator;
                continue;
            }

            if ($currentIndicatorCode && ($rubricLabel !== '' || $rubricScoreRaw !== '')) {
                $subsections[$currentSubsection][$currentIndicatorCode]['options'][] = $this->buildOption(
                    $currentIndicatorKey,
                    $rubricLabel,
                    $rubricScoreRaw,
                    count($subsections[$currentSubsection][$currentIndicatorCode]['options']) + 1
                );
                $flatIndicators[$currentIndicatorKey] = $subsections[$currentSubsection][$currentIndicatorCode];
                $markingCodeMap[$schemaService->normalizeMarkingCode($currentIndicatorCode)] = $subsections[$currentSubsection][$currentIndicatorCode];
                continue;
            }

            if ($bil === '' && $indicatorText === '' && $rubricLabel === '' && $rubricScoreRaw === '') {
                $currentIndicatorKey = null;
                $currentIndicatorCode = null;
                $currentRubricPrimaryLabel = null;
            }
        }

        if (empty($subsections)) {
            return null;
        }

        return [
            'order' => $sectionMeta['order'],
            'label' => $sectionMeta['label'],
            'subsections' => $subsections,
            'indicators' => $flatIndicators,
            'marking_code_map' => $markingCodeMap,
            'max' => round($sectionMax, 2),
        ];
    }

    protected function mapSheet(string $sheetName): ?array
    {
        $normalized = Str::lower(trim($sheetName));

        return match (true) {
            str_contains($normalized, 'bhg 2'), str_contains($normalized, 'pengurusan') => [
                'slug' => 'pengurusan',
                'order' => 2,
                'label' => 'BAHAGIAN 2: ELEMEN PENGURUSAN',
            ],
            str_contains($normalized, 'bhg 3'), str_contains($normalized, 'pendidikan'), str_contains($normalized, 'p & i') => [
                'slug' => 'pendidikan',
                'order' => 3,
                'label' => 'BAHAGIAN 3: PENDIDIKAN & INOVASI (P & I)',
            ],
            str_contains($normalized, 'bhg 4'), str_contains($normalized, 'komuniti') => [
                'slug' => 'komuniti',
                'order' => 4,
                'label' => 'BAHAGIAN 4: ELEMEN KOMUNITI',
            ],
            str_contains($normalized, 'bhg 5'), str_contains($normalized, 'alam sekitar'), str_contains($normalized, 'alam-sekitar') => [
                'slug' => 'alam-sekitar',
                'order' => 5,
                'label' => 'BAHAGIAN 5: ELEMEN ALAM SEKITAR',
            ],
            str_contains($normalized, 'bhg 6'), str_contains($normalized, 'kesejahteraan') => [
                'slug' => 'kesejahteraan',
                'order' => 6,
                'label' => 'BAHAGIAN 6: KESEJAHTERAAN',
            ],
            default => null,
        };
    }

    protected function buildProfileSection(): array
    {
        return [
            'order' => 1,
            'label' => 'BAHAGIAN 1: PROFIL',
            'subsections' => [
                'Seksyen I: Seksyen I merupakan maklumat profil berkaitan PTJ masing-masing.' => [
                    '1.S1' => [
                        'indicator_key' => 'profil_seksyen_1_bundle',
                        'code' => '1.S1',
                        'question' => 'Kelengkapan maklumat profil PTJ (Butiran 1 hingga 5)',
                        'max' => 5.0,
                        'options' => [
                            ['code' => 'profil_seksyen_1_bundle_option_1', 'label' => 'Tidak lengkap', 'score' => 0.0],
                            ['code' => 'profil_seksyen_1_bundle_option_2', 'label' => 'Lengkap', 'score' => 5.0],
                        ],
                        'source_indicator_keys' => [
                            'profil_1_1_pusat_tanggungjawab',
                            'profil_1_2_nama_dekan',
                            'profil_1_3_no_vot',
                            'profil_1_4_nama',
                            'profil_1_4_jawatan',
                            'profil_1_4_telefon',
                            'profil_1_4_emel',
                            'profil_1_5_jumlah_bangunan',
                        ],
                    ],
                ],
                'Seksyen II: Seksyen II merupakan bahagian yang menerangkan Sekolah/Pejabat/Bahagian/Unit di tempat anda. Semua soalan bergantung kepada maklumat/data di Sekolah/Pejabat/Bahagian/Unit.' => [
                    '1.S2A' => [
                        'indicator_key' => 'profil_seksyen_2_bundle',
                        'code' => '1.S2A',
                        'question' => 'Kelengkapan maklumat staf dan pelajar (Butiran 1 hingga 5)',
                        'max' => 2.0,
                        'options' => [
                            ['code' => 'profil_seksyen_2_bundle_option_1', 'label' => 'Tidak lengkap', 'score' => 0.0],
                            ['code' => 'profil_seksyen_2_bundle_option_2', 'label' => 'Lengkap', 'score' => 2.0],
                        ],
                        'source_indicator_keys' => [
                            'profil_2_1_jumlah_staf',
                            'profil_2_2_jumlah_staf_tetap',
                            'profil_2_3_jumlah_staf_kontrak',
                            'profil_2_4_jumlah_pelajar',
                            'profil_2_5_jumlah_pelajar_antarabangsa',
                        ],
                    ],
                    '1.S2B' => [
                        'indicator_key' => 'profil_2_6_pengiktirafan',
                        'code' => '1.S2B',
                        'question' => 'Pengiktirafan (Anugerah) berkaitan kelestarian',
                        'max' => 1.0,
                        'options' => [
                            ['code' => 'profil_2_6_pengiktirafan_option_1', 'label' => 'Tiada', 'score' => 0.0],
                            ['code' => 'profil_2_6_pengiktirafan_option_2', 'label' => 'Ada', 'score' => 1.0],
                        ],
                        'source_indicator_keys' => ['profil_2_6_pengiktirafan'],
                    ],
                    '1.S2C' => [
                        'indicator_key' => 'profil_2_7_peta_kawasan',
                        'code' => '1.S2C',
                        'question' => 'Peta kawasan PTJ',
                        'max' => 1.0,
                        'options' => [
                            ['code' => 'profil_2_7_peta_kawasan_option_1', 'label' => 'Tiada', 'score' => 0.0],
                            ['code' => 'profil_2_7_peta_kawasan_option_2', 'label' => 'Ada', 'score' => 1.0],
                        ],
                        'source_indicator_keys' => ['profil_2_7_peta_kawasan'],
                    ],
                    '1.S2D' => [
                        'indicator_key' => 'profil_2_8_laman_bundle',
                        'code' => '1.S2D',
                        'question' => 'Laman sesawang / socmed / FB / IG',
                        'max' => 6.0,
                        'parts' => [
                            [
                                'key' => 'laman_sesawang',
                                'label' => 'Laman sesawang / socmed / FB / IG',
                                'options' => [
                                    ['code' => 'profil_2_8_laman_bundle_option_1', 'label' => 'Tiada', 'score' => 0.0],
                                    ['code' => 'profil_2_8_laman_bundle_option_2', 'label' => 'Ya', 'score' => 4.0],
                                ],
                                'extras' => [],
                            ],
                            [
                                'key' => 'tarikh_kemaskini',
                                'label' => 'Tarikh kemaskini',
                                'options' => [
                                    ['code' => 'profil_2_8_laman_bundle_option_3', 'label' => 'Tiada', 'score' => 0.0],
                                    ['code' => 'profil_2_8_laman_bundle_option_4', 'label' => 'Dikemaskini', 'score' => 2.0],
                                ],
                                'extras' => [],
                            ],
                        ],
                        'source_indicator_keys' => [
                            'profil_2_8_link_pembuktian',
                            'profil_2_8_tarikh_kemaskini',
                        ],
                    ],
                ],
            ],
            'indicators' => [
                'profil_seksyen_1_bundle' => [
                    'indicator_key' => 'profil_seksyen_1_bundle',
                    'code' => '1.S1',
                    'question' => 'Kelengkapan maklumat profil PTJ (Butiran 1 hingga 5)',
                    'max' => 5.0,
                    'options' => [
                        ['code' => 'profil_seksyen_1_bundle_option_1', 'label' => 'Tidak lengkap', 'score' => 0.0],
                        ['code' => 'profil_seksyen_1_bundle_option_2', 'label' => 'Lengkap', 'score' => 5.0],
                    ],
                    'source_indicator_keys' => [
                        'profil_1_1_pusat_tanggungjawab',
                        'profil_1_2_nama_dekan',
                        'profil_1_3_no_vot',
                        'profil_1_4_nama',
                        'profil_1_4_jawatan',
                        'profil_1_4_telefon',
                        'profil_1_4_emel',
                        'profil_1_5_jumlah_bangunan',
                    ],
                ],
                'profil_seksyen_2_bundle' => [
                    'indicator_key' => 'profil_seksyen_2_bundle',
                    'code' => '1.S2A',
                    'question' => 'Kelengkapan maklumat staf dan pelajar (Butiran 1 hingga 5)',
                    'max' => 2.0,
                    'options' => [
                        ['code' => 'profil_seksyen_2_bundle_option_1', 'label' => 'Tidak lengkap', 'score' => 0.0],
                        ['code' => 'profil_seksyen_2_bundle_option_2', 'label' => 'Lengkap', 'score' => 2.0],
                    ],
                    'source_indicator_keys' => [
                        'profil_2_1_jumlah_staf',
                        'profil_2_2_jumlah_staf_tetap',
                        'profil_2_3_jumlah_staf_kontrak',
                        'profil_2_4_jumlah_pelajar',
                        'profil_2_5_jumlah_pelajar_antarabangsa',
                    ],
                ],
                'profil_2_6_pengiktirafan' => [
                    'indicator_key' => 'profil_2_6_pengiktirafan',
                    'code' => '1.S2B',
                    'question' => 'Pengiktirafan (Anugerah) berkaitan kelestarian',
                    'max' => 1.0,
                    'options' => [
                        ['code' => 'profil_2_6_pengiktirafan_option_1', 'label' => 'Tiada', 'score' => 0.0],
                        ['code' => 'profil_2_6_pengiktirafan_option_2', 'label' => 'Ada', 'score' => 1.0],
                    ],
                    'source_indicator_keys' => ['profil_2_6_pengiktirafan'],
                ],
                'profil_2_7_peta_kawasan' => [
                    'indicator_key' => 'profil_2_7_peta_kawasan',
                    'code' => '1.S2C',
                    'question' => 'Peta kawasan PTJ',
                    'max' => 1.0,
                    'options' => [
                        ['code' => 'profil_2_7_peta_kawasan_option_1', 'label' => 'Tiada', 'score' => 0.0],
                        ['code' => 'profil_2_7_peta_kawasan_option_2', 'label' => 'Ada', 'score' => 1.0],
                    ],
                    'source_indicator_keys' => ['profil_2_7_peta_kawasan'],
                ],
                'profil_2_8_laman_bundle' => [
                    'indicator_key' => 'profil_2_8_laman_bundle',
                    'code' => '1.S2D',
                    'question' => 'Laman sesawang / socmed / FB / IG',
                    'max' => 6.0,
                    'parts' => [
                        [
                            'key' => 'laman_sesawang',
                            'label' => 'Laman sesawang / socmed / FB / IG',
                            'options' => [
                                ['code' => 'profil_2_8_laman_bundle_option_1', 'label' => 'Tiada', 'score' => 0.0],
                                ['code' => 'profil_2_8_laman_bundle_option_2', 'label' => 'Ya', 'score' => 4.0],
                            ],
                            'extras' => [],
                        ],
                        [
                            'key' => 'tarikh_kemaskini',
                            'label' => 'Tarikh kemaskini',
                            'options' => [
                                ['code' => 'profil_2_8_laman_bundle_option_3', 'label' => 'Tiada', 'score' => 0.0],
                                ['code' => 'profil_2_8_laman_bundle_option_4', 'label' => 'Dikemaskini', 'score' => 2.0],
                            ],
                            'extras' => [],
                        ],
                    ],
                    'source_indicator_keys' => [
                        'profil_2_8_link_pembuktian',
                        'profil_2_8_tarikh_kemaskini',
                    ],
                ],
            ],
            'marking_code_map' => [],
            'max' => 15.0,
        ];
    }

    protected function resolveHeaderMap(array $rows): array
    {
        $aliases = [
            'bil' => ['bil.', 'bil'],
            'indikator' => ['indikator', 'indicator'],
            'max_score' => ['nilai markah penuh', 'markah penuh'],
        ];

        for ($rowIndex = 0; $rowIndex < min(count($rows), 20); $rowIndex++) {
            $resolved = $this->scanHeaderRows(array_slice($rows, $rowIndex, 2), $aliases);

            if (isset($resolved['bil'], $resolved['indikator'], $resolved['max_score'])) {
                $resolved = $this->resolveRubricColumns($rows, $rowIndex, $resolved);

                if (!isset($resolved['rubric_score'], $resolved['rubric_label_primary'])) {
                    continue;
                }

                if (($resolved['bil'] + 1) < $resolved['indikator']) {
                    $resolved['code_suffix'] = $resolved['bil'] + 1;
                }

                return [$rowIndex, $resolved];
            }
        }

        return [null, []];
    }

    protected function scanHeaderRows(array $rows, array $aliases): array
    {
        $resolved = [];

        foreach ($rows as $row) {
            foreach ($row as $colIndex => $value) {
                $normalized = $this->normalizeHeader((string) $value);
                foreach ($aliases as $key => $options) {
                    foreach ($options as $option) {
                        if ($normalized === $this->normalizeHeader($option)) {
                            $resolved[$key] = $colIndex;
                        }
                    }
                }
            }
        }

        return $resolved;
    }

    protected function resolveRubricColumns(array $rows, int $headerRowIndex, array $resolved): array
    {
        $labelCandidates = [];
        $scoreCandidates = [];
        $startColumn = (($resolved['indikator'] ?? 0) + 1);
        $endColumn = (($resolved['max_score'] ?? 0) - 1);

        for ($rowIndex = $headerRowIndex + 1; $rowIndex < min(count($rows), $headerRowIndex + 80); $rowIndex++) {
            $row = $rows[$rowIndex];
            $bil = trim((string) ($row[$resolved['bil']] ?? ''));

            if (!$this->isIndicatorCode($bil) && $bil === '') {
                continue;
            }

            for ($col = $startColumn; $col <= $endColumn; $col++) {
                $value = trim((string) ($row[$col] ?? ''));
                if ($value === '') {
                    continue;
                }

                if ($this->looksNumeric($value)) {
                    $scoreCandidates[$col] = ($scoreCandidates[$col] ?? 0) + 1;
                } else {
                    $labelCandidates[$col] = ($labelCandidates[$col] ?? 0) + 1;
                }
            }
        }

        if (!empty($scoreCandidates)) {
            arsort($scoreCandidates);
            $resolved['rubric_score'] = (int) array_key_first($scoreCandidates);
        }

        if (!isset($resolved['rubric_score'])) {
            return $resolved;
        }

        $labelColumns = array_keys(array_filter($labelCandidates, fn (int $count, int $col) => $col < $resolved['rubric_score'], ARRAY_FILTER_USE_BOTH));
        sort($labelColumns);

        if (!empty($labelColumns)) {
            $resolved['rubric_label_primary'] = $labelColumns[0];
            $resolved['rubric_label_secondary'] = end($labelColumns);
        }

        return $resolved;
    }

    protected function isSubsectionLabel(string $indicatorText, string $bil, string $rubricLabel, string $rubricScoreRaw): bool
    {
        if ($rubricLabel !== '' || $rubricScoreRaw !== '') {
            return false;
        }

        if ($bil !== '' && !$this->isIndicatorCode($bil) && preg_match('/^\d+\.\d+(?:\.\d+)?\s+.+$/', $bil)) {
            return true;
        }

        return $bil === '' && $indicatorText !== '' && preg_match('/^\d+\.\d+\s+.+$/', $indicatorText);
    }

    protected function normalizeHeader(string $value): string
    {
        $value = Str::lower(trim($value));
        $value = preg_replace('/\s+/', ' ', $value) ?? $value;

        return trim($value);
    }

    protected function isIndicatorCode(string $value): bool
    {
        return (bool) preg_match('/^\d+(?:\.\d+)*(?:\s*\((?:[a-z]+|i|ii|iii|iv|v)\))?$/i', trim($value));
    }

    protected function normalizeIndicatorCode(string $value): string
    {
        $value = trim($value);
        $value = preg_replace('/\s+/', '', $value) ?? $value;

        return strtolower($value);
    }

    protected function resolveIndicatorCode(string $bil, string $codeSuffix, ?string $currentIndicatorBaseCode): ?string
    {
        if ($this->isIndicatorCode($bil)) {
            $baseCode = $this->normalizeIndicatorCode($bil);

            if ($this->isCodeSuffix($codeSuffix)) {
                return $baseCode . '(' . strtolower($codeSuffix) . ')';
            }

            return $baseCode;
        }

        if ($bil === '' && $currentIndicatorBaseCode && $this->isCodeSuffix($codeSuffix)) {
            return $currentIndicatorBaseCode . '(' . strtolower($codeSuffix) . ')';
        }

        return null;
    }

    protected function resolveRubricLabel(array $row, array $headerMap, ?string &$currentRubricPrimaryLabel): string
    {
        $primary = trim((string) ($row[$headerMap['rubric_label_primary']] ?? ''));
        $secondary = trim((string) ($row[$headerMap['rubric_label_secondary']] ?? ''));

        if ($secondary !== '') {
            if ($primary !== '') {
                $currentRubricPrimaryLabel = $primary;
            }

            return $currentRubricPrimaryLabel !== null && $currentRubricPrimaryLabel !== ''
                ? $currentRubricPrimaryLabel . ' - ' . $secondary
                : $secondary;
        }

        if ($primary !== '') {
            $currentRubricPrimaryLabel = $primary;
        }

        return $primary;
    }

    protected function buildOption(string $indicatorKey, string $label, string $scoreRaw, int $index): array
    {
        $score = $this->toNumeric($scoreRaw);
        $cleanLabel = $label !== '' ? $label : 'Pilihan ' . $index;

        return [
            'code' => $indicatorKey . '_option_' . $index,
            'label' => $cleanLabel,
            'score' => $score,
        ];
    }

    protected function toNumeric(string $value): float
    {
        $value = str_replace(',', '.', $value);
        preg_match('/-?\d+(?:\.\d+)?/', $value, $matches);

        return isset($matches[0]) ? (float) $matches[0] : 0.0;
    }

    protected function looksNumeric(string $value): bool
    {
        return preg_match('/^-?\d+(?:[.,]\d+)?$/', str_replace(' ', '', $value)) === 1;
    }

    protected function isCodeSuffix(string $value): bool
    {
        return preg_match('/^(?:[a-z]|i|ii|iii|iv|v)$/i', trim($value)) === 1;
    }
}
