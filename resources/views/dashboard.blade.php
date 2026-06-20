@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Dashboard</h1>
        <p class="text-muted mb-0">Role-based overview of submissions and evaluations.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted text-uppercase small">Submissions</div>
                <div class="h4 mb-0">{{ $submissionCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted text-uppercase small">Draft</div>
                <div class="h4 mb-0">{{ $statusCounts['draft'] ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted text-uppercase small">Submitted</div>
                <div class="h4 mb-0">{{ $statusCounts['submitted'] ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted text-uppercase small">Reviewed</div>
                <div class="h4 mb-0">{{ $statusCounts['reviewed'] ?? 0 }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h5 mb-0">Recent Submissions</h2>
                <small class="text-muted">Latest five records</small>
            </div>
            <a class="btn btn-sm btn-primary" href="{{ route('submissions.create') }}">New Submission</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
            <tr>
                <th>PTJ</th>
                <th>Status</th>
                <th>Updated</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse($recentSubmissions as $submission)
                <tr>
                    <td>{{ $submission->ptj_name }}</td>
                    <td><span class="badge text-bg-light">{{ ucfirst($submission->status) }}</span></td>
                    <td>{{ $submission->updated_at?->diffForHumans() }}</td>
                    <td class="text-end">
                        <a class="btn btn-outline-primary btn-sm" href="{{ route('submissions.show', $submission) }}">Open</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-muted text-center py-3">No submissions yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
