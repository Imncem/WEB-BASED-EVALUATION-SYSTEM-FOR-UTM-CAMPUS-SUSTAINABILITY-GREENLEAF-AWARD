@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Submission Detail</h1>
        <p class="text-muted mb-0">Semak jawapan PTJ dan bukti.</p>
    </div>
    <div class="ms-auto d-flex gap-2">
        <a class="btn btn-outline-dark" href="{{ route('submissions.preview', $submission) }}" target="_blank">PDF Preview</a>
        <a class="btn btn-outline-secondary" href="{{ route('submissions.edit', $submission) }}">Edit</a>
        @if(in_array(($currentUser?->roleValue() ?? ''), ['admin', 'evaluator'], true))
            <a class="btn btn-primary" href="{{ route('evaluations.create', $submission) }}">Evaluate</a>
        @endif
        @if(($currentUser?->roleValue() ?? null) === 'admin')
            <button class="btn btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#assignEvaluatorPanel" aria-expanded="false">
                Assign Evaluator
            </button>
        @endif
    </div>
</div>

<div class="card shadow-sm border-0 mb-3">
    <div class="card-body row g-3">
        <div class="col-md-3">
            <div class="text-muted small">Status</div>
            <div class="fw-semibold">{{ ucfirst($submission->status) }}</div>
        </div>
        <div class="col-md-3">
            <div class="text-muted small">PTJ</div>
            <div class="fw-semibold">{{ $submission->ptj_name }}</div>
        </div>
        <div class="col-md-3">
            <div class="text-muted small">Dekran/Pengarah</div>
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

@if(($currentUser?->roleValue() ?? null) === 'admin')
    <div class="collapse mb-3" id="assignEvaluatorPanel">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h2 class="h5 mb-3">Assign Evaluator</h2>
                @if($activeAssignment)
                    <div class="alert alert-info py-2">
                        Evaluator aktif: <strong>{{ $activeAssignment->evaluator?->name }}</strong>
                        ({{ $activeAssignment->evaluator?->evaluator_id ?: 'No ID' }})
                    </div>
                @endif

                @if($availableEvaluators->isEmpty())
                    <p class="text-muted mb-0">Tiada evaluator tersedia buat masa ini.</p>
                @else
                    <form method="POST" action="{{ $activeAssignment ? route('admin.submissions.reassign', $submission) : route('admin.submissions.assign', $submission) }}">
                        @csrf
                        <div class="row g-2 align-items-end">
                            <div class="col-md-9">
                                <label class="form-label">Evaluator tersedia</label>
                                <select name="evaluator_id" class="form-select" required>
                                    <option value="">Pilih evaluator</option>
                                    @foreach($availableEvaluators as $evaluator)
                                        <option value="{{ $evaluator->id }}">
                                            {{ $evaluator->name }}
                                            ({{ $evaluator->evaluator_id ?: 'No ID' }})
                                            - Beban: {{ $evaluator->current_assignments }}/{{ $evaluator->max_assignments }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 d-grid">
                                <button class="btn btn-primary" type="submit">
                                    {{ $activeAssignment ? 'Tukar Evaluator' : 'Tetapkan Evaluator' }}
                                </button>
                            </div>
                        </div>
                    </form>
                @endif

                @if($activeAssignment)
                    <form method="POST" action="{{ route('admin.submissions.cancel', $submission) }}" class="mt-2">
                        @csrf
                        <button class="btn btn-outline-danger btn-sm" type="submit">
                            Batalkan Penugasan Aktif
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endif

@foreach($sectionDefinitions as $section)
    @php
        $sectionIndicators = $submission->indicators->where('section_id', optional($sections->firstWhere('slug', $section['slug']))?->id);
    @endphp
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h5 mb-0">{{ $section['name'] }}</h2>
                <small class="text-muted">{{ $section['description'] ?? '' }}</small>
            </div>
        </div>
        <div class="card-body">
            @foreach($section['indicators'] as $indicatorDef)
                @if($indicatorDef['response_type'] === 'note')
                    <div class="mb-3 text-muted fst-italic">{{ $indicatorDef['title'] }}</div>
                    @continue
                @endif

                @php
                    $indicator = $sectionIndicators->firstWhere('indicator_key', $indicatorDef['key']);
                @endphp

                <div class="mb-3 p-3 bg-light rounded">
                    @include('submissions.partials.indicator-response', [
                        'indicator' => $indicator,
                        'indicatorDef' => $indicatorDef,
                    ])
                </div>
            @endforeach
        </div>
    </div>
@endforeach

@if(in_array(($currentUser?->roleValue() ?? ''), ['admin', 'evaluator'], true))
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Evaluation</h2>
        </div>
        <div class="card-body">
            @if($submittedEvaluation)
            <div class="mb-3">
                <div class="fw-semibold">Overall Score</div>
                <div class="h4 mb-0">{{ number_format((float) $submittedEvaluation->total_score, 2) }} / {{ number_format((float) $submittedEvaluation->max_score, 2) }}</div>
                <div class="text-muted small">
                    Evaluator: {{ $submittedEvaluation->evaluator?->name ?? 'Evaluator' }}
                    @if($submittedEvaluation->submitted_at)
                        · Submitted {{ $submittedEvaluation->submitted_at->diffForHumans() }}
                    @endif
                </div>
            </div>
            <div class="row g-3">
                @foreach(($submittedEvaluation->section_totals ?? []) as $sectionSlug => $sectionTotal)
                    <div class="col-md-4">
                        <div class="border rounded p-3 bg-light">
                            <div class="text-muted small">{{ collect($sectionDefinitions)->firstWhere('slug', $sectionSlug)['name'] ?? $sectionSlug }}</div>
                            <div class="h6 mb-1">{{ number_format((float) ($sectionTotal['score'] ?? 0), 2) }} / {{ number_format((float) ($sectionTotal['max'] ?? 0), 2) }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
            @elseif($submission->evaluationScores->isEmpty())
                <p class="text-muted mb-0">No scores yet. Click Evaluate to start.</p>
            @else
                <div class="row g-3">
                    @foreach($submission->evaluationScores as $score)
                        <div class="col-md-4">
                            <div class="border rounded p-3 bg-light">
                                <div class="text-muted small">{{ $score->section?->name }}</div>
                                <div class="h6 mb-1">Score: {{ $score->score }} / {{ $score->max_score }}</div>
                                <div class="text-muted small">By: {{ $score->evaluator?->name ?? 'Evaluator' }}</div>
                                <div class="small mt-1">{{ $score->comment }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endif
@endsection
