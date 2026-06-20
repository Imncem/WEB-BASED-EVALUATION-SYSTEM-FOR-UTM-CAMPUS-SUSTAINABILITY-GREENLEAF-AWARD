@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Evaluator Dashboard</h1>
        <p class="text-muted mb-0">Semak semua penghantaran PTJ dan buat penilaian.</p>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="bg-light">
            <tr>
                <th>Nama PTJ</th>
                <th>Fakulti</th>
                <th>Dicipta</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse($submissions as $submission)
                @php
                    $latestAssignment = $submission->evaluatorAssignments->first();
                    $latestEvaluation = $latestAssignment?->submissionEvaluation;
                @endphp
                <tr>
                    <td class="fw-semibold">{{ $submission->ptj_name ?? 'N/A' }}</td>
                    <td>{{ $submission->faculty_details ?? '-' }}</td>
                    <td>{{ $submission->created_at?->format('d M Y') ?? '-' }}</td>
                    <td class="text-end">
                        @if($latestEvaluation?->status === 'submitted')
                            <span class="badge text-bg-success me-2">Submitted</span>
                        @elseif($latestEvaluation?->status === 'draft')
                            <span class="badge text-bg-warning me-2">Draft</span>
                        @endif
                        <a class="btn btn-primary btn-sm" href="{{ route('evaluator.evaluations.entry', $submission) }}">Evaluate</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">Tiada penghantaran ditemui.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
