@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Results Summary</h1>
        <p class="text-muted mb-0">Overall evaluation results by year and faculty.</p>
    </div>
    <div class="ms-auto">
        <a class="btn btn-primary" href="{{ route('reports.generate') }}">Generate Report</a>
    </div>
</div>

<form method="GET" action="{{ route('results.summary') }}" class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label" for="year">Year</label>
                <select id="year" name="year" class="form-select">
                    <option value="">All years</option>
                    @foreach($availableYears as $year)
                        <option value="{{ $year }}" {{ (string) ($filters['year'] ?? '') === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label" for="faculty">Faculty</label>
                <select id="faculty" name="faculty" class="form-select">
                    <option value="">All faculties</option>
                    @foreach($availableFaculties as $faculty)
                        <option value="{{ $faculty }}" {{ ($filters['faculty'] ?? '') === $faculty ? 'selected' : '' }}>{{ $faculty }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                <a class="btn btn-outline-secondary" href="{{ route('results.summary') }}">Reset</a>
            </div>
        </div>
    </div>
</form>

@if($filterErrors->isNotEmpty())
    <div class="alert alert-danger">
        @foreach($filterErrors as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@else
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">Reviewed Submissions</div>
                    <div class="h4 mb-0">{{ $summary['count'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">Total Score</div>
                    <div class="h4 mb-0">{{ number_format((float) $summary['total_score'], 2) }} / {{ number_format((float) $summary['max_score'], 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">Average</div>
                    <div class="h4 mb-0">{{ number_format((float) $summary['average_percent'], 2) }}%</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="bg-light">
                <tr>
                    <th>Faculty</th>
                    <th>Year</th>
                    <th>Score</th>
                    <th>Evaluator</th>
                    <th>Submitted</th>
                </tr>
                </thead>
                <tbody>
                @forelse($evaluations as $evaluation)
                    <tr>
                        <td class="fw-semibold">{{ $evaluation->submission?->ptj_name ?? 'N/A' }}</td>
                        <td>{{ $evaluation->submitted_at?->format('Y') }}</td>
                        <td>{{ number_format((float) $evaluation->total_score, 2) }} / {{ number_format((float) $evaluation->max_score, 2) }}</td>
                        <td>{{ $evaluation->evaluator?->name ?? 'Evaluator' }}</td>
                        <td>{{ $evaluation->submitted_at?->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">No results found</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
