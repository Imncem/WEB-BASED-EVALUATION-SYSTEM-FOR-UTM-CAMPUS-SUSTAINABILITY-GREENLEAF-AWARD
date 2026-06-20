@extends('layouts.app')

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h4 mb-0">PDF Preview</h1>
        <small class="text-muted">Cetakan mesra PDF untuk penilaian.</small>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('submissions.download', $submission) }}">Download PDF</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><strong>PTJ:</strong> {{ $submission->ptj_name }}</div>
            <div class="col-md-4"><strong>Dekan:</strong> {{ $submission->dean_name }}</div>
            <div class="col-md-4"><strong>VOT:</strong> {{ $submission->vot_number }}</div>
            <div class="col-12"><strong>Butiran:</strong> {{ $submission->faculty_details }}</div>
        </div>
    </div>
</div>

@foreach($sectionDefinitions as $section)
    @php
        $sectionIndicators = $submission->indicators->where('section_id', optional($sections->firstWhere('slug', $section['slug']))?->id);
    @endphp
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white">
            <div class="fw-semibold">{{ $section['name'] }}</div>
            <small class="text-muted">{{ $section['description'] ?? '' }}</small>
        </div>
        <div class="card-body">
            @foreach($section['indicators'] as $indicatorDef)
                @if($indicatorDef['response_type'] === 'note')
                    <div class="mb-2 text-muted fst-italic">{{ $indicatorDef['title'] }}</div>
                    @continue
                @endif

                @php
                    $indicator = $sectionIndicators->firstWhere('indicator_key', $indicatorDef['key']);
                @endphp

                <div class="mb-3">
                    @include('submissions.partials.indicator-response', [
                        'indicator' => $indicator,
                        'indicatorDef' => $indicatorDef,
                    ])
                </div>
            @endforeach
        </div>
    </div>
@endforeach

@if(in_array(($currentUser?->roleValue() ?? ''), ['admin', 'evaluator'], true) && $submittedEvaluation)
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white">
            <div class="fw-semibold">Evaluation Summary</div>
        </div>
        <div class="card-body">
            <div class="mb-2">
                <strong>Overall:</strong>
                {{ number_format((float) $submittedEvaluation->total_score, 2) }} / {{ number_format((float) $submittedEvaluation->max_score, 2) }}
            </div>
            @foreach(($submittedEvaluation->section_totals ?? []) as $sectionSlug => $sectionTotal)
                <div>
                    <strong>{{ collect($sectionDefinitions)->firstWhere('slug', $sectionSlug)['name'] ?? $sectionSlug }}:</strong>
                    {{ number_format((float) ($sectionTotal['score'] ?? 0), 2) }} / {{ number_format((float) ($sectionTotal['max'] ?? 0), 2) }}
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
