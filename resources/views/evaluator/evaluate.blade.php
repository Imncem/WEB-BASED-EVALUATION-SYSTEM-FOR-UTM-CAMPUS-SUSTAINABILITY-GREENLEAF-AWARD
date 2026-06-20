@extends('layouts.app')

@section('content')
@php
    $rubricSelections = $evaluation->rubric_selections ?? [];
    $sectionTotals = $summary['section_totals'] ?? [];
    $isEditable = ($currentUser?->roleValue() ?? null) === 'evaluator' && $evaluation->status !== 'submitted';
@endphp

<style>
    .marking-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 1.5rem;
        align-items: start;
    }

    .marking-sticky {
        position: sticky;
        top: 1.5rem;
    }

    .indicator-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.1fr) minmax(320px, 0.9fr);
        gap: 1rem;
    }

    .rubric-option {
        border: 1px solid #dbe2ea;
        border-radius: 0.75rem;
        padding: 0.75rem 0.875rem;
        background: #fff;
        margin-bottom: 0.75rem;
    }

    .rubric-schema-table td,
    .rubric-schema-table th {
        vertical-align: top;
    }

    .section-total-item {
        display: flex;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.5rem 0;
        border-bottom: 1px solid #edf2f7;
    }

    .section-total-item:last-child {
        border-bottom: 0;
    }

    @media (max-width: 1200px) {
        .marking-layout {
            grid-template-columns: 1fr;
        }

        .marking-sticky {
            position: static;
        }
    }

    @media (max-width: 992px) {
        .indicator-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1">Semakan Pemarkahan</h1>
        <p class="text-muted mb-0">PTJ: {{ $submission->ptj_name ?? 'N/A' }}</p>
    </div>
    <div class="text-end">
        <div class="small text-muted">Status Evaluasi</div>
        <div class="fw-semibold text-uppercase">{{ $evaluation->status }}</div>
    </div>
</div>

<div class="marking-layout">
    <div>
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body row g-3">
                <div class="col-md-3">
                    <div class="text-muted small">Status Submission</div>
                    <div class="fw-semibold">{{ ucfirst($submission->status) }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">PTJ</div>
                    <div class="fw-semibold">{{ $submission->ptj_name }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">Dekan/Pengarah</div>
                    <div class="fw-semibold">{{ $submission->dean_name }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">VOT</div>
                    <div class="fw-semibold">{{ $submission->vot_number }}</div>
                </div>
                <div class="col-12">
                    <div class="text-muted small">Butiran</div>
                    <div class="fw-semibold">{{ $submission->faculty_details }}</div>
                </div>
            </div>
        </div>

        <form id="evaluation-form">
            @csrf

            @foreach($sectionDefinitions as $section)
                @php
                    $sectionIndicators = $submission->indicators->where('section_id', optional($submission->indicators->firstWhere('indicator_key', $section['indicators'][0]['key']))?->section_id);
                    $sectionMarking = $section['marking'] ?? ['max' => 0];
                @endphp
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="h5 mb-0">{{ $section['name'] }}</h2>
                            <small class="text-muted">{{ $section['description'] ?? '' }}</small>
                        </div>
                        <div class="badge text-bg-light">
                            Max {{ number_format((float) ($sectionMarking['max'] ?? 0), 2) }}
                        </div>
                    </div>
                    <div class="card-body">
                        @foreach($section['indicators'] as $indicatorDef)
                            @if($indicatorDef['response_type'] === 'note')
                                <div class="mb-3 text-muted fst-italic">{{ $indicatorDef['title'] }}</div>
                                @continue
                            @endif

                            @php
                                $indicator = $submission->indicators->firstWhere('indicator_key', $indicatorDef['key']);
                                $marking = $indicatorDef['marking'] ?? null;
                                $selection = $rubricSelections[$indicatorDef['key']] ?? [];
                                $options = $marking['options'] ?? [];
                                $selectedCode = old("rubrics.{$indicatorDef['key']}.rubric_code", $selection['rubric_code'] ?? '');
                                $selectedComment = old("rubrics.{$indicatorDef['key']}.comment", $selection['comment'] ?? '');
                                $maxScore = (float) ($marking['max'] ?? 0);
                            @endphp

                            <div class="card border-0 bg-light mb-3">
                                <div class="card-body indicator-grid">
                                    <div>
                                        @include('submissions.partials.indicator-response', [
                                            'indicator' => $indicator,
                                            'indicatorDef' => $indicatorDef,
                                        ])
                                    </div>
                                    <div class="bg-white border rounded-3 p-3">
                                        @if($marking)
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div>
                                                    <div class="fw-semibold">Marking Schema</div>
                                                    <small class="text-muted">Kod {{ $indicatorDef['marking_code'] ?? '-' }}</small>
                                                </div>
                                                <span class="badge text-bg-light">Max {{ number_format($maxScore, 2) }}</span>
                                            </div>

                                            <div class="table-responsive mb-3">
                                                <table class="table table-sm rubric-schema-table mb-0">
                                                    <thead>
                                                    <tr>
                                                        <th>Pilihan</th>
                                                        <th class="text-end">Skor</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($options as $option)
                                                        <tr>
                                                            <td>{{ $option['label'] }}</td>
                                                            <td class="text-end">{{ number_format((float) $option['score'], 2) }}</td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>

                                            @if(count($options) <= 6)
                                                <div class="mb-3">
                                                    @foreach($options as $option)
                                                        <label class="rubric-option d-flex gap-2">
                                                            <input
                                                                type="radio"
                                                                name="rubrics[{{ $indicatorDef['key'] }}][rubric_code]"
                                                                value="{{ $option['code'] }}"
                                                                data-rubric-input
                                                                data-section="{{ $section['slug'] }}"
                                                                data-indicator="{{ $indicatorDef['key'] }}"
                                                                data-max="{{ $maxScore }}"
                                                                data-score="{{ number_format((float) $option['score'], 2, '.', '') }}"
                                                                {{ $selectedCode === $option['code'] ? 'checked' : '' }}
                                                                {{ $isEditable ? '' : 'disabled' }}
                                                            >
                                                            <span>
                                                                <span class="d-block fw-semibold">{{ $option['label'] }}</span>
                                                                <span class="text-muted small">{{ number_format((float) $option['score'], 2) }} markah</span>
                                                            </span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            @else
                                                <div class="mb-3">
                                                    <label class="form-label">Pilihan Rubrik</label>
                                                    <select
                                                        class="form-select"
                                                        name="rubrics[{{ $indicatorDef['key'] }}][rubric_code]"
                                                        data-rubric-select
                                                        data-section="{{ $section['slug'] }}"
                                                        data-indicator="{{ $indicatorDef['key'] }}"
                                                        data-max="{{ $maxScore }}"
                                                        {{ $isEditable ? '' : 'disabled' }}
                                                    >
                                                        <option value="">Pilih rubrik</option>
                                                        @foreach($options as $option)
                                                            <option
                                                                value="{{ $option['code'] }}"
                                                                data-score="{{ number_format((float) $option['score'], 2, '.', '') }}"
                                                                {{ $selectedCode === $option['code'] ? 'selected' : '' }}
                                                            >
                                                                {{ $option['label'] }} ({{ number_format((float) $option['score'], 2) }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            @endif

                                            <div>
                                                <label class="form-label">Komen Evaluator</label>
                                                <textarea
                                                    class="form-control"
                                                    rows="3"
                                                    name="rubrics[{{ $indicatorDef['key'] }}][comment]"
                                                    {{ $isEditable ? '' : 'readonly' }}
                                                >{{ $selectedComment }}</textarea>
                                            </div>
                                        @else
                                            <div class="text-muted">
                                                Tiada marking schema untuk indikator ini.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            @if($isEditable)
                <div class="d-flex justify-content-end gap-2 mb-4">
                    <button
                        type="submit"
                        class="btn btn-outline-secondary"
                        formaction="{{ route('evaluator.evaluations.saveDraft', $submission) }}"
                        formmethod="POST"
                    >
                        Save Draft
                    </button>
                    <button
                        type="submit"
                        class="btn btn-primary"
                        formaction="{{ route('evaluator.evaluations.submit', $submission) }}"
                        formmethod="POST"
                    >
                        Submit Evaluation
                    </button>
                </div>
            @endif
        </form>
    </div>

    <div class="marking-sticky">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h2 class="h6 mb-0">Ringkasan Markah</h2>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="small text-muted">Progress</div>
                    <div class="fw-semibold">
                        <span id="completion-count">{{ $scoredIndicators }}</span> / {{ $totalScoredIndicators }} indikator
                    </div>
                </div>

                <div id="section-summary">
                    @foreach($sectionDefinitions as $section)
                        @php
                            $sectionScore = $sectionTotals[$section['slug']]['score'] ?? 0;
                            $sectionMax = $sectionTotals[$section['slug']]['max'] ?? 0;
                        @endphp
                        <div class="section-total-item">
                            <span>{{ $section['name'] }}</span>
                            <span>
                                <strong data-section-score="{{ $section['slug'] }}">{{ number_format((float) $sectionScore, 2) }}</strong>
                                /
                                <span data-section-max="{{ $section['slug'] }}">{{ number_format((float) $sectionMax, 2) }}</span>
                            </span>
                        </div>
                    @endforeach
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Jumlah</span>
                    <span class="fw-semibold">
                        <span id="overall-score">{{ number_format((float) ($summary['total_score'] ?? 0), 2) }}</span>
                        /
                        <span id="overall-max">{{ number_format((float) ($summary['max_score'] ?? 0), 2) }}</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const sectionMax = {};
        const seenIndicators = new Set();

        document.querySelectorAll('[data-rubric-input], [data-rubric-select]').forEach((input) => {
            const section = input.dataset.section;
            const indicator = input.dataset.indicator;
            const max = parseFloat(input.dataset.max || 0);
            if (!section || !indicator) {
                return;
            }

            const seenKey = `${section}:${indicator}`;
            if (seenIndicators.has(seenKey)) {
                return;
            }

            seenIndicators.add(seenKey);
            sectionMax[section] = (sectionMax[section] || 0) + max;
        });

        Object.keys(sectionMax).forEach((section) => {
            const maxNode = document.querySelector(`[data-section-max="${section}"]`);
            if (maxNode) {
                maxNode.textContent = sectionMax[section].toFixed(2);
            }
        });

        const computeSelectedScore = (indicator) => {
            const checked = document.querySelector(`[data-rubric-input][data-indicator="${indicator}"]:checked`);
            if (checked) {
                return parseFloat(checked.dataset.score || 0);
            }

            const select = document.querySelector(`[data-rubric-select][data-indicator="${indicator}"]`);
            if (select && select.selectedIndex >= 0) {
                const option = select.options[select.selectedIndex];
                return parseFloat(option?.dataset?.score || 0);
            }

            return 0;
        };

        const hasSelection = (indicator) => {
            const checked = document.querySelector(`[data-rubric-input][data-indicator="${indicator}"]:checked`);
            if (checked) {
                return true;
            }

            const select = document.querySelector(`[data-rubric-select][data-indicator="${indicator}"]`);
            return !!(select && select.value);
        };

        const updateSummary = () => {
            const sectionTotals = {};
            let totalScore = 0;
            let completion = 0;

            document.querySelectorAll('[data-rubric-input], [data-rubric-select]').forEach((input) => {
                const section = input.dataset.section;
                const indicator = input.dataset.indicator;
                if (!section || !indicator) {
                    return;
                }

                if (!(indicator in sectionTotals)) {
                    sectionTotals[indicator] = true;
                    const score = computeSelectedScore(indicator);
                    totalScore += score;
                    if (hasSelection(indicator)) {
                        completion += 1;
                    }
                }
            });

            Object.keys(sectionMax).forEach((section) => {
                let score = 0;
                const indicators = new Set();
                document.querySelectorAll(`[data-section="${section}"]`).forEach((input) => {
                    const indicator = input.dataset.indicator;
                    if (!indicator || indicators.has(indicator)) {
                        return;
                    }
                    indicators.add(indicator);
                    score += computeSelectedScore(indicator);
                });

                const scoreNode = document.querySelector(`[data-section-score="${section}"]`);
                if (scoreNode) {
                    scoreNode.textContent = score.toFixed(2);
                }
            });

            const overallScore = document.getElementById('overall-score');
            if (overallScore) {
                overallScore.textContent = totalScore.toFixed(2);
            }

            const completionNode = document.getElementById('completion-count');
            if (completionNode) {
                completionNode.textContent = completion;
            }
        };

        document.addEventListener('change', (event) => {
            if (event.target.matches('[data-rubric-input], [data-rubric-select]')) {
                updateSummary();
            }
        });

        updateSummary();
    })();
</script>
@endsection
