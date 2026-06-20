@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Evaluate Submission</h1>
        <p class="text-muted mb-0">{{ $submission->ptj_name }} — score each section.</p>
    </div>
</div>

<form method="POST" action="{{ route('evaluations.store', $submission) }}">
    @csrf
    <div class="row g-3">
        @foreach($sections as $section)
            @php
                $existing = $scores[$section->id] ?? null;
                $definition = $sectionDefinitions[$section->slug] ?? null;
            @endphp
            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white d-flex justify-content-between">
                        <div>
                            <h2 class="h6 mb-0">{{ $section->name }}</h2>
                            <small class="text-muted">{{ $definition['description'] ?? '' }}</small>
                        </div>
                        @if($definition['max_score'] ?? null)
                            <span class="badge text-bg-light">Max {{ $definition['max_score'] }}</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <label class="form-label">Score</label>
                            <input type="number" name="scores[{{ $section->slug }}][score]" class="form-control" min="0" max="{{ $definition['max_score'] ?? 100 }}" value="{{ old("scores.{$section->slug}.score", $existing?->score) }}" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Max Score</label>
                            <input type="number" name="scores[{{ $section->slug }}][max_score]" class="form-control" min="0" value="{{ old("scores.{$section->slug}.max_score", $existing->max_score ?? ($definition['max_score'] ?? null)) }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Comment</label>
                            <textarea name="scores[{{ $section->slug }}][comment]" class="form-control" rows="2">{{ old("scores.{$section->slug}.comment", $existing?->comment) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="text-end mt-3">
        <button type="submit" class="btn btn-primary px-4">Save Scores</button>
    </div>
</form>
@endsection
