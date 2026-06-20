@extends('layouts.app')

@section('content')
@php
    $currentSectionSummary = $sectionSummaries[$currentSection['slug']] ?? ['score' => 0, 'max' => 0, 'completed_count' => 0, 'total_count' => 0];
    $sectionCount = count($orderedSections);
    $currentIndex = collect($orderedSections)->search(fn (array $section) => $section['slug'] === $currentSection['slug']);
@endphp

<style>
    .evaluation-missing-card {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.12);
    }

    .evaluation-missing-part {
        border-color: #dc3545 !important;
        background: #fff5f5 !important;
    }

    .evaluation-missing-part .form-label,
    .evaluation-missing-part .fw-semibold {
        color: #b02a37;
    }

    .evaluation-missing-option {
        border-color: #dc3545 !important;
    }

    .evaluation-missing-section {
        border-color: #dc3545 !important;
        color: #dc3545 !important;
        background: #fff5f5 !important;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.12);
    }

    .evaluation-missing-section .small {
        color: #b02a37 !important;
    }
</style>

<div class="d-flex flex-column flex-xl-row align-items-xl-start gap-4">
    <div class="flex-grow-1">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <h1 class="h3 mb-1">{{ $currentSection['name'] }}</h1>
                <p class="text-muted mb-0">Semak respons PTJ dan beri markah berdasarkan skema pemarkahan Excel.</p>
            </div>
            <div class="text-muted small">
                Bahagian {{ ($currentIndex === false ? 0 : $currentIndex + 1) }} / {{ $sectionCount }}
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @foreach($orderedSections as $section)
                        @php
                            $stepSummary = $sectionSummaries[$section['slug']] ?? ['completed_count' => 0, 'total_count' => 0];
                            $isDone = (int) ($stepSummary['completed_count'] ?? 0) >= (int) ($stepSummary['total_count'] ?? 0) && (int) ($stepSummary['total_count'] ?? 0) > 0;
                            $isCurrent = $section['slug'] === $currentSection['slug'];
                        @endphp
                        <a
                            href="{{ route('evaluator.evaluations.show', ['submission' => $submission, 'sectionSlug' => $section['slug']]) }}"
                            class="btn {{ $isCurrent ? 'btn-primary' : 'btn-outline-secondary' }} text-start"
                            data-section-step="{{ $section['slug'] }}"
                            data-section-name="{{ $section['name'] }}"
                        >
                            <div class="fw-semibold">{{ $section['name'] }}</div>
                            <div class="small {{ $isCurrent ? 'text-white-50' : 'text-muted' }}">
                                {{ $isDone ? 'Done' : 'In progress' }}
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <form id="section-evaluation-form" method="POST" action="{{ route('evaluator.evaluations.saveDraft', ['submission' => $submission, 'sectionSlug' => $currentSection['slug']]) }}">
            @csrf

            @foreach($currentSection['subsections'] as $subsection)
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">{{ $subsection['label'] }}</h2>
                    </div>
                    <div class="card-body">
                        @foreach($subsection['items'] as $item)
                            @php
                                $indicatorKey = $item['indicator_key'];
                                $selectedCode = old("rubrics.$indicatorKey.marking_code", $item['selection']['marking_code'] ?? '');
                                $commentValue = old("rubrics.$indicatorKey.comment", $item['selection']['comment'] ?? '');
                                $inputMode = count($item['options']) <= 6 ? 'radio' : 'select';
                                $selectionParts = old("rubrics.$indicatorKey.parts", $item['selection']['parts'] ?? []);
                                $requiredPartCount = collect($item['parts'] ?? [])->filter(fn (array $part) => !empty($part['options']))->count();
                            @endphp

                            <div class="border rounded p-3 mb-4 evaluator-indicator-card" data-indicator-card="{{ $indicatorKey ?: $item['marking_code'] }}" data-required-parts="{{ $requiredPartCount }}" data-indicator-title="{{ $item['question'] }}">
                                <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                    <div>
                                        <div class="text-muted small">{{ $item['marking_code'] }}</div>
                                        <h3 class="h6 mb-0">{{ $item['question'] }}</h3>
                                    </div>
                                    <span class="badge text-bg-light border">Max {{ number_format((float) $item['max'], 2) }}</span>
                                </div>

                                <div class="row g-4">
                                    <div class="col-lg-7">
                                        <div class="mb-3">
                                            <div class="fw-semibold mb-2">Respons PTJ</div>
                                            @if($item['indicator_definition'] && $item['response_indicator'])
                                                <div class="bg-light rounded p-3">
                                                    @include('submissions.partials.indicator-response', [
                                                        'indicator' => $item['response_indicator'],
                                                        'indicatorDef' => $item['indicator_definition'],
                                                    ])
                                                </div>
                                            @elseif(!empty($item['response_bundle']))
                                                <div class="bg-light rounded p-3 d-flex flex-column gap-3">
                                                    @foreach($item['response_bundle'] as $bundleItem)
                                                        <div class="border rounded bg-white p-3">
                                                            @if($bundleItem['indicator_definition'] && $bundleItem['response_indicator'])
                                                                @include('submissions.partials.indicator-response', [
                                                                    'indicator' => $bundleItem['response_indicator'],
                                                                    'indicatorDef' => $bundleItem['indicator_definition'],
                                                                ])
                                                            @elseif($bundleItem['indicator_definition'])
                                                                <div class="fw-semibold mb-1">{{ $bundleItem['indicator_definition']['title'] }}</div>
                                                                <div class="text-muted">Tiada respons PTJ disimpan.</div>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @elseif($item['indicator_definition'])
                                                <div class="bg-light rounded p-3 text-muted">
                                                    Tiada respons PTJ disimpan untuk indikator ini.
                                                </div>
                                            @else
                                                <div class="alert alert-warning mb-0">
                                                    Indikator ini wujud dalam skema pemarkahan tetapi belum dipetakan ke `config/utmcs.php`.
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-lg-5">
                                        <div class="mb-3">
                                            <div class="fw-semibold mb-2">Skema Pemarkahan (Rujukan)</div>
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered align-middle mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Pilihan</th>
                                                            <th class="text-end">Skor</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($item['options'] as $option)
                                                            <tr>
                                                                <td>{{ $option['label'] }}</td>
                                                                <td class="text-end">{{ number_format((float) ($option['score'] ?? 0), 2) }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        @if($indicatorKey)
                                            @if(!empty($item['parts']))
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Markah evaluator</label>
                                                    <div class="d-flex flex-column gap-3">
                                                        @foreach($item['parts'] as $part)
                                                            @php
                                                                $partSelection = $selectionParts[$part['key']] ?? [];
                                                                $selectedPartCode = $partSelection['option_code'] ?? '';
                                                                $partInputMode = count($part['options']) <= 6 ? 'radio' : 'select';
                                                            @endphp
                                                            <div class="border rounded p-3 bg-white" data-required-part-wrapper data-part-key="{{ $part['key'] }}" data-part-label="{{ $part['label'] }}" data-has-options="{{ !empty($part['options']) ? '1' : '0' }}">
                                                                <div class="fw-semibold mb-2">{{ $part['label'] }}</div>

                                                                @if(!empty($part['options']))
                                                                    @if($partInputMode === 'radio')
                                                                        <div class="d-flex flex-column gap-2">
                                                                            @foreach($part['options'] as $option)
                                                                                <label class="border rounded p-2">
                                                                                    <input
                                                                                        class="form-check-input me-2 evaluator-score-input evaluator-required-part"
                                                                                        type="radio"
                                                                                        name="rubrics[{{ $indicatorKey }}][parts][{{ $part['key'] }}][option_code]"
                                                                                        value="{{ $option['code'] }}"
                                                                                        data-section="{{ $currentSection['slug'] }}"
                                                                                        data-indicator="{{ $indicatorKey }}"
                                                                                        data-part="{{ $part['key'] }}"
                                                                                        data-score="{{ $option['score'] }}"
                                                                                        data-option-label="{{ $option['label'] }}"
                                                                                        @checked($selectedPartCode === $option['code'])
                                                                                    >
                                                                                    <span class="fw-semibold">{{ $option['label'] }}</span>
                                                                                    <span class="text-muted">({{ number_format((float) ($option['score'] ?? 0), 2) }})</span>
                                                                                </label>
                                                                            @endforeach
                                                                        </div>
                                                                    @else
                                                                        <select
                                                                            class="form-select evaluator-score-select evaluator-required-part @error("rubrics.$indicatorKey.parts.{$part['key']}.option_code") is-invalid @enderror"
                                                                            name="rubrics[{{ $indicatorKey }}][parts][{{ $part['key'] }}][option_code]"
                                                                            data-section="{{ $currentSection['slug'] }}"
                                                                            data-indicator="{{ $indicatorKey }}"
                                                                            data-part="{{ $part['key'] }}"
                                                                        >
                                                                            <option value="">Pilih rubrik</option>
                                                                            @foreach($part['options'] as $option)
                                                                                <option
                                                                                    value="{{ $option['code'] }}"
                                                                                    data-score="{{ $option['score'] }}"
                                                                                    data-option-label="{{ $option['label'] }}"
                                                                                    @selected($selectedPartCode === $option['code'])
                                                                                >
                                                                                    {{ $option['label'] }} ({{ number_format((float) ($option['score'] ?? 0), 2) }})
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    @endif
                                                                    @error("rubrics.$indicatorKey.parts.{$part['key']}.option_code")
                                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                    @enderror
                                                                @endif

                                                                @if(!empty($part['extras']))
                                                                    <div class="mt-3 d-flex flex-column gap-2">
                                                                        @foreach($part['extras'] as $extra)
                                                                            @php
                                                                                $extraChecked = filter_var($partSelection['extras'][$extra['key']] ?? false, FILTER_VALIDATE_BOOLEAN);
                                                                            @endphp
                                                                            <label class="form-check">
                                                                                <input
                                                                                    class="form-check-input evaluator-score-extra"
                                                                                    type="checkbox"
                                                                                    name="rubrics[{{ $indicatorKey }}][parts][{{ $part['key'] }}][extras][{{ $extra['key'] }}]"
                                                                                    value="1"
                                                                                    data-section="{{ $currentSection['slug'] }}"
                                                                                    data-indicator="{{ $indicatorKey }}"
                                                                                    data-part="{{ $part['key'] }}"
                                                                                    data-score="{{ $extra['score'] }}"
                                                                                    @checked($extraChecked)
                                                                                >
                                                                                <span class="form-check-label">
                                                                                    {{ $extra['label'] }} ({{ number_format((float) ($extra['score'] ?? 0), 2) }})
                                                                                </span>
                                                                            </label>
                                                                        @endforeach
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @else
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Markah evaluator</label>
                                                    @if($inputMode === 'radio')
                                                        <div class="d-flex flex-column gap-2">
                                                            @foreach($item['options'] as $option)
                                                                <label class="border rounded p-2 bg-white">
                                                                    <input
                                                                        class="form-check-input me-2 evaluator-score-input evaluator-required-part"
                                                                        type="radio"
                                                                        name="rubrics[{{ $indicatorKey }}][marking_code]"
                                                                        value="{{ $option['code'] }}"
                                                                        data-section="{{ $currentSection['slug'] }}"
                                                                        data-indicator="{{ $indicatorKey }}"
                                                                        data-score="{{ $option['score'] }}"
                                                                        data-option-label="{{ $option['label'] }}"
                                                                        @checked($selectedCode === $option['code'])
                                                                    >
                                                                    <span class="fw-semibold">{{ $option['label'] }}</span>
                                                                    <span class="text-muted">({{ number_format((float) ($option['score'] ?? 0), 2) }})</span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <select
                                                            class="form-select evaluator-score-select evaluator-required-part @error("rubrics.$indicatorKey.marking_code") is-invalid @enderror"
                                                            name="rubrics[{{ $indicatorKey }}][marking_code]"
                                                            data-section="{{ $currentSection['slug'] }}"
                                                            data-indicator="{{ $indicatorKey }}"
                                                        >
                                                            <option value="">Pilih rubrik</option>
                                                            @foreach($item['options'] as $option)
                                                                <option
                                                                    value="{{ $option['code'] }}"
                                                                    data-score="{{ $option['score'] }}"
                                                                    data-option-label="{{ $option['label'] }}"
                                                                    @selected($selectedCode === $option['code'])
                                                                >
                                                                    {{ $option['label'] }} ({{ number_format((float) ($option['score'] ?? 0), 2) }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    @endif
                                                    @error("rubrics.$indicatorKey.marking_code")
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            @endif

                                            <div>
                                                <label class="form-label fw-semibold" for="comment-{{ $indicatorKey }}">Ulasan evaluator</label>
                                                <textarea
                                                    id="comment-{{ $indicatorKey }}"
                                                    class="form-control"
                                                    name="rubrics[{{ $indicatorKey }}][comment]"
                                                    rows="3"
                                                >{{ $commentValue }}</textarea>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="d-flex flex-wrap justify-content-between gap-2 pb-4">
                <div class="d-flex gap-2">
                    @if($previousSectionSlug)
                        <a class="btn btn-outline-secondary" href="{{ route('evaluator.evaluations.show', ['submission' => $submission, 'sectionSlug' => $previousSectionSlug]) }}">Previous Section</a>
                    @else
                        <button class="btn btn-outline-secondary" type="button" disabled>Previous Section</button>
                    @endif

                    @if($nextSectionSlug)
                        <a class="btn btn-outline-primary" href="{{ route('evaluator.evaluations.show', ['submission' => $submission, 'sectionSlug' => $nextSectionSlug]) }}">Next Section</a>
                    @else
                        <button class="btn btn-outline-primary" type="button" disabled>Next Section</button>
                    @endif
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary" type="submit">Save Draft</button>
                    @if(!$nextSectionSlug)
                        <div id="final-submit-warning" class="alert alert-danger py-2 px-3 mb-0 d-none" role="alert"></div>
                        <button
                            id="submit-final-button"
                            class="btn btn-success"
                            type="submit"
                            formaction="{{ route('evaluator.evaluations.submit', ['submission' => $submission, 'sectionSlug' => $currentSection['slug']]) }}"
                        >
                            Submit Final
                        </button>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <aside class="flex-shrink-0" style="width: 320px;">
        <div class="card shadow-sm border-0 position-sticky" style="top: 1.5rem;">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">Ringkasan Markah</h2>
                <button
                    class="btn btn-sm btn-outline-secondary"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#scoreBreakdownPanel"
                    aria-expanded="false"
                    aria-controls="scoreBreakdownPanel"
                >
                    Lihat pecahan
                </button>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="text-muted small">Semasa</div>
                    <div class="fw-semibold" id="current-section-title">{{ $currentSection['name'] }}</div>
                    <div id="current-section-progress">{{ $currentSectionSummary['completed_count'] ?? 0 }} / {{ $currentSectionSummary['total_count'] ?? 0 }} lengkap</div>
                    <div class="h5 mb-0" id="current-section-score">{{ number_format((float) ($currentSectionSummary['score'] ?? 0), 2) }} / {{ number_format((float) ($currentSectionSummary['max'] ?? 0), 2) }}</div>
                </div>

                <div class="mb-3">
                    <div class="text-muted small">Keseluruhan</div>
                    <div id="overall-progress">{{ $summary['completed_count'] ?? 0 }} / {{ $summary['total_count'] ?? 0 }} lengkap</div>
                    <div class="h4 mb-0" id="overall-score">{{ number_format((float) ($summary['total_score'] ?? 0), 2) }} / {{ number_format((float) ($summary['max_score'] ?? 0), 2) }}</div>
                </div>

                <div class="collapse border-top pt-3" id="scoreBreakdownPanel">
                    @foreach($orderedSections as $section)
                        @php
                            $stepSummary = $sectionSummaries[$section['slug']] ?? ['score' => 0, 'max' => 0, 'completed_count' => 0, 'total_count' => 0];
                        @endphp
                        <div class="d-flex justify-content-between align-items-start mb-2" data-section-summary="{{ $section['slug'] }}">
                            <div class="pe-3">
                                <div class="fw-semibold small">{{ $section['name'] }}</div>
                                <div class="text-muted small section-progress-text">{{ $stepSummary['completed_count'] ?? 0 }} / {{ $stepSummary['total_count'] ?? 0 }}</div>
                            </div>
                            <div class="text-end small">
                                <div class="section-score-text">{{ number_format((float) ($stepSummary['score'] ?? 0), 2) }} / {{ number_format((float) ($stepSummary['max'] ?? 0), 2) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </aside>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const currentSection = @json($currentSection['slug']);
    const sectionSummaries = @json($sectionSummaries);
    const overallTotalCount = Number(@json($summary['total_count'] ?? 0));
    const allScoreFields = document.querySelectorAll('.evaluator-score-input, .evaluator-score-select, .evaluator-score-extra');
    const fixedCurrentSectionMax = Number(@json($currentSectionSummary['max'] ?? 0));
    const fixedOverallMax = Number(@json($summary['max_score'] ?? 0));
    const form = document.getElementById('section-evaluation-form');
    const finalSubmitButton = document.getElementById('submit-final-button');
    const finalSubmitWarning = document.getElementById('final-submit-warning');

    function selectedScoreFields(card) {
        const selectedFields = [];

        card.querySelectorAll('.evaluator-score-input:checked, .evaluator-score-extra:checked').forEach((input) => {
            selectedFields.push(input);
        });

        card.querySelectorAll('.evaluator-score-select').forEach((select) => {
            if (select.value) {
                selectedFields.push(select);
            }
        });

        return selectedFields;
    }

    function selectedFieldScore(field) {
        if (field.matches('select')) {
            const option = field.options[field.selectedIndex];
            return Number(option?.dataset.score || 0);
        }

        return Number(field.dataset.score || 0);
    }

    function selectedFieldLabel(field) {
        if (field.matches('select')) {
            const option = field.options[field.selectedIndex];
            return option?.dataset.optionLabel || option?.textContent || '';
        }

        return field.dataset.optionLabel || '';
    }

    function isZeroExclusionField(field) {
        const label = selectedFieldLabel(field).trim().toLowerCase();

        return selectedFieldScore(field) === 0 && /^(tidak|tiada)\b/u.test(label);
    }

    function cardHasZeroExclusionSelection(card) {
        return selectedScoreFields(card)
            .filter((field) => !field.classList.contains('evaluator-score-extra'))
            .some(isZeroExclusionField);
    }

    function updateTotals() {
        let currentSectionScore = 0;
        let currentSectionCompleted = 0;
        let overallScore = 0;
        let overallCompleted = 0;

        document.querySelectorAll('.evaluator-indicator-card').forEach((card) => {
            const requiredParts = Number(card.dataset.requiredParts || 0);
            const selectedFields = selectedScoreFields(card);

            if (cardHasZeroExclusionSelection(card)) {
                currentSectionCompleted += 1;
                return;
            }

            selectedFields.forEach((field) => {
                currentSectionScore += selectedFieldScore(field);
            });

            if (requiredParts === 0) {
                if (selectedFields.length > 0) {
                    currentSectionCompleted += 1;
                }
                return;
            }

            const selectedPartKeys = new Set();
            selectedFields
                .filter((field) => !field.classList.contains('evaluator-score-extra'))
                .forEach((field) => {
                if (field.dataset.part) {
                    selectedPartKeys.add(field.dataset.part);
                } else {
                    selectedPartKeys.add('main');
                }
            });

            if (selectedPartKeys.size >= requiredParts) {
                currentSectionCompleted += 1;
            }
        });

        const baseCurrentSection = sectionSummaries[currentSection] || { score: 0, max: 0, completed_count: 0, total_count: 0 };
        const currentSectionTotalCount = Number(baseCurrentSection.total_count || 0);
        overallScore = currentSectionScore;
        overallCompleted = currentSectionCompleted;

        Object.entries(sectionSummaries).forEach(([slug, summary]) => {
            if (slug === currentSection) {
                return;
            }

            overallScore += Number(summary.score || 0);
            overallCompleted += Number(summary.completed_count || 0);
        });

        document.getElementById('current-section-progress').textContent = `${currentSectionCompleted} / ${currentSectionTotalCount} lengkap`;
        document.getElementById('current-section-score').textContent = `${currentSectionScore.toFixed(2)} / ${fixedCurrentSectionMax.toFixed(2)}`;
        document.getElementById('overall-progress').textContent = `${overallCompleted} / ${overallTotalCount} lengkap`;
        document.getElementById('overall-score').textContent = `${overallScore.toFixed(2)} / ${fixedOverallMax.toFixed(2)}`;

        const currentSectionSummary = document.querySelector(`[data-section-summary="${currentSection}"]`);
        if (currentSectionSummary) {
            currentSectionSummary.querySelector('.section-progress-text').textContent = `${currentSectionCompleted} / ${currentSectionTotalCount}`;
            currentSectionSummary.querySelector('.section-score-text').textContent = `${currentSectionScore.toFixed(2)} / ${fixedCurrentSectionMax.toFixed(2)}`;
        }
    }

    function clearMissingHighlights() {
        document.querySelectorAll('.evaluation-missing-card, .evaluation-missing-part, .evaluation-missing-option').forEach((element) => {
            element.classList.remove('evaluation-missing-card', 'evaluation-missing-part', 'evaluation-missing-option');
        });

        document.querySelectorAll('.evaluation-missing-section').forEach((element) => {
            element.classList.remove('evaluation-missing-section');
        });

        document.querySelectorAll('[data-section-summary].text-danger').forEach((element) => {
            element.classList.remove('text-danger');
        });

        if (finalSubmitWarning) {
            finalSubmitWarning.classList.add('d-none');
            finalSubmitWarning.textContent = '';
        }
    }

    function fieldHasSelection(field) {
        if (field.matches('select')) {
            return Boolean(field.value);
        }

        if (field.matches('input[type="radio"], input[type="checkbox"]')) {
            return field.checked;
        }

        return Boolean(field.value);
    }

    function findIncompleteCurrentSectionItems() {
        const incomplete = [];

        document.querySelectorAll('.evaluator-indicator-card').forEach((card) => {
            let cardIncomplete = false;

            if (cardHasZeroExclusionSelection(card)) {
                return;
            }

            const requiredParts = Number(card.dataset.requiredParts || 0);
            if (requiredParts > 0) {
                card.querySelectorAll('[data-required-part-wrapper][data-has-options="1"]').forEach((part) => {
                    const partFields = Array.from(part.querySelectorAll('.evaluator-score-input, .evaluator-score-select'));
                    const hasSelection = partFields.some(fieldHasSelection);

                    if (!hasSelection) {
                        cardIncomplete = true;
                        part.classList.add('evaluation-missing-part');
                        part.querySelectorAll('label.border, select').forEach((option) => {
                            option.classList.add('evaluation-missing-option');
                        });
                    }
                });
            } else {
                const fields = Array.from(card.querySelectorAll('.evaluator-score-input, .evaluator-score-select'));
                const hasSelection = fields.some(fieldHasSelection);

                if (fields.length > 0 && !hasSelection) {
                    cardIncomplete = true;
                    fields.forEach((field) => {
                        const option = field.closest('label.border') || field;
                        option.classList.add('evaluation-missing-option');
                    });
                }
            }

            if (cardIncomplete) {
                card.classList.add('evaluation-missing-card');
                incomplete.push(card);
            }
        });

        return incomplete;
    }

    function incompleteSavedSections() {
        return Object.entries(sectionSummaries)
            .filter(([slug]) => slug !== currentSection)
            .filter(([, summary]) => Number(summary.completed_count || 0) < Number(summary.total_count || 0))
            .map(([slug]) => slug);
    }

    function sectionName(slug) {
        const sectionStep = document.querySelector(`[data-section-step="${slug}"]`);

        return sectionStep?.dataset.sectionName || slug;
    }

    function showFinalSubmitWarning(message) {
        if (!finalSubmitWarning) {
            return;
        }

        finalSubmitWarning.textContent = message;
        finalSubmitWarning.classList.remove('d-none');
    }

    allScoreFields.forEach((field) => {
        field.addEventListener('change', function () {
            clearMissingHighlights();
            updateTotals();
        });
    });

    if (form && finalSubmitButton) {
        form.addEventListener('submit', function (event) {
            if (event.submitter !== finalSubmitButton) {
                return;
            }

            clearMissingHighlights();

            const incompleteCurrentItems = findIncompleteCurrentSectionItems();
            const otherIncompleteSections = incompleteSavedSections();

            if (incompleteCurrentItems.length > 0) {
                event.preventDefault();
                showFinalSubmitWarning('Sila lengkapkan semua markah yang ditanda merah sebelum submit final.');
                incompleteCurrentItems[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            if (otherIncompleteSections.length > 0) {
                event.preventDefault();
                const names = otherIncompleteSections.map(sectionName).join(', ');
                showFinalSubmitWarning(`Masih ada bahagian belum lengkap: ${names}. Buka bahagian yang ditanda merah, lengkapkan markah, dan Save Draft dahulu.`);

                otherIncompleteSections.forEach((slug) => {
                    const sectionStep = document.querySelector(`[data-section-step="${slug}"]`);
                    if (sectionStep) {
                        sectionStep.classList.add('evaluation-missing-section');
                    }

                    const sectionSummary = document.querySelector(`[data-section-summary="${slug}"]`);
                    if (sectionSummary) {
                        sectionSummary.classList.add('text-danger');
                    }
                });

                document.querySelector(`[data-section-step="${otherIncompleteSections[0]}"]`)?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }

    updateTotals();
});
</script>
@endsection
