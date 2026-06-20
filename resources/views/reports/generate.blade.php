@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Generate Report</h1>
        <p class="text-muted mb-0">Prepare and download an evaluation results report.</p>
    </div>
</div>

@if($filterError)
    <div class="alert alert-danger">{{ $filterError }}</div>
@endif

<div class="card shadow-sm border-0 mb-3">
    <div class="card-header bg-white">
        <h2 class="h5 mb-0">Report generation dialog</h2>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('reports.generate') }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label" for="year">Year</label>
                <select id="year" name="year" class="form-select">
                    <option value="">All years</option>
                    @foreach($availableYears as $year)
                        <option value="{{ $year }}" {{ (string) ($filters['year'] ?? '') === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="format">File format</label>
                <select id="format" name="format" class="form-select">
                    <option value="">Select format</option>
                    <option value="pdf" {{ ($filters['format'] ?? 'pdf') === 'pdf' ? 'selected' : '' }}>PDF</option>
                </select>
            </div>
            <div class="col-md-3 d-grid">
                <button type="submit" class="btn btn-primary">Prepare Report</button>
            </div>
        </form>
    </div>
</div>

@if(!$filterError)
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="fw-semibold">
                        Report{{ !empty($filters['year']) ? ' for year '.$filters['year'] : '' }} is prepared
                    </div>
                    <div class="text-muted small">{{ $preparedCount }} result record{{ $preparedCount === 1 ? '' : 's' }} included.</div>
                </div>
                <a class="btn btn-success" href="{{ route('reports.download', ['year' => $filters['year'] ?? '', 'format' => $filters['format'] ?? '']) }}">
                    Download Report
                </a>
            </div>
        </div>
    </div>
@endif
@endsection
