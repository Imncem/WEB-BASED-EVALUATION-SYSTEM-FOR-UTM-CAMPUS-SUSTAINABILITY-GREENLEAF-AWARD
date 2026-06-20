@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Submission History</h1>
        <p class="text-muted mb-0">Previous PTJ submissions with evidence uploads per indicator.</p>
    </div>
    <div class="ms-auto">
        <a class="btn btn-primary" href="{{ route('submissions.create') }}">New Submission</a>
    </div>
</div>

<form method="GET" action="{{ route('submissions.index') }}" class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label" for="date">Submission date</label>
                <input type="date" id="date" name="date" class="form-control" value="{{ $filters['date'] ?? '' }}">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="ptj">PTJ</label>
                <input type="search" id="ptj" name="ptj" class="form-control" value="{{ $filters['ptj'] ?? '' }}" placeholder="Search by PTJ">
            </div>
            <div class="col-md-2">
                <label class="form-label" for="year">Year</label>
                <select id="year" name="year" class="form-select">
                    <option value="">All years</option>
                    @foreach($availableYears as $year)
                        <option value="{{ $year }}" {{ (string) ($filters['year'] ?? '') === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label" for="faculty">Faculty</label>
                <select id="faculty" name="faculty" class="form-select">
                    <option value="">All faculties</option>
                    @foreach($availableFaculties as $faculty)
                        <option value="{{ $faculty }}" {{ ($filters['faculty'] ?? '') === $faculty ? 'selected' : '' }}>{{ $faculty }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                <a class="btn btn-outline-secondary" href="{{ route('submissions.index') }}">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="bg-light">
            <tr>
                <th>PTJ</th>
                <th>Status</th>
                <th>Submitted</th>
                <th>Updated</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse($submissions as $submission)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $submission->ptj_name ?? 'N/A' }}</div>
                        <small class="text-muted">{{ $submission->vot_number }}</small>
                    </td>
                    <td><span class="badge text-bg-light">{{ ucfirst($submission->status) }}</span></td>
                    <td>{{ ($submission->submitted_at ?? $submission->created_at)?->format('Y-m-d') }}</td>
                    <td>{{ $submission->updated_at?->diffForHumans() }}</td>
                    <td class="text-end">
                        <a class="btn btn-outline-primary btn-sm" href="{{ route('submissions.show', $submission) }}">View</a>
                        <a class="btn btn-outline-secondary btn-sm" href="{{ route('submissions.edit', $submission) }}">Edit</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">
                        {{ !empty($filters['year'] ?? null) || !empty($filters['faculty'] ?? null) ? 'No submissions found' : 'No records found' }}
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">
        {{ $submissions->links() }}
    </div>
</div>
@endsection
