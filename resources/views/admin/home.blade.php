@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Admin Dashboard</h1>
        <p class="text-muted mb-0">Senarai respons PTJ dan status penugasan evaluator.</p>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="bg-light">
            <tr>
                <th>Fakulti/PTJ</th>
                <th>Status</th>
                <th>Evaluator Aktif</th>
                <th>Dikemas kini</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse($submissions as $submission)
                @php
                    $activeAssignment = $submission->evaluatorAssignments
                        ->first(function ($assignment) {
                            return in_array($assignment->status, ['assigned', 'accepted'], true);
                        });
                @endphp
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $submission->ptj_name ?: 'N/A' }}</div>
                        <small class="text-muted">{{ $submission->vot_number ?: '-' }}</small>
                    </td>
                    <td><span class="badge text-bg-light">{{ ucfirst($submission->status) }}</span></td>
                    <td>
                        @if($activeAssignment?->evaluator)
                            <div class="fw-semibold">{{ $activeAssignment->evaluator->name }}</div>
                            <small class="text-muted">{{ $activeAssignment->evaluator->evaluator_id ?: 'No ID' }}</small>
                        @else
                            <span class="text-muted">Belum ditetapkan</span>
                        @endif
                    </td>
                    <td>{{ $submission->updated_at?->diffForHumans() }}</td>
                    <td class="text-end">
                        <a class="btn btn-outline-primary btn-sm" href="{{ route('submissions.show', $submission) }}">Lihat Ringkasan</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">Tiada submission setakat ini.</td>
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
