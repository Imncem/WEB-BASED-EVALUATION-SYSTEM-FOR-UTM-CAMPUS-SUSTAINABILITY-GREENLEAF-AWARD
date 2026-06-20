<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Submission;
use App\Models\SubmissionEvaluatorAssignment;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $submissions = Submission::with([
            'user',
            'evaluatorAssignments' => function ($query) {
                $query->with('evaluator')->latest('assigned_at');
            },
        ])->latest()->paginate(10);

        return view('admin.home', [
            'submissions' => $submissions,
        ]);
    }

    public function assignEvaluator(Request $request, Submission $submission): RedirectResponse
    {
        $activeAssignment = $this->activeAssignment($submission);
        if ($activeAssignment) {
            return back()->withErrors(['evaluator_id' => 'Submission ini sudah mempunyai evaluator aktif. Guna fungsi reassign.']);
        }

        $evaluator = $this->validatedEvaluator($request);
        if ($evaluator instanceof RedirectResponse) {
            return $evaluator;
        }

        try {
            DB::transaction(function () use ($submission, $evaluator, $request) {
                $ok = $this->createAssignment($submission, $evaluator, $request->user()?->id);
                if (!$ok) {
                    throw new RuntimeException('Assignment create failed');
                }
            });
        } catch (RuntimeException $exception) {
            return back()->withErrors(['evaluator_id' => 'Gagal menetapkan evaluator. Sila cuba semula.']);
        }

        return back()->with('success', 'Evaluator berjaya ditetapkan.');
    }

    public function reassignEvaluator(Request $request, Submission $submission): RedirectResponse
    {
        $activeAssignment = $this->activeAssignment($submission);
        if (!$activeAssignment) {
            return back()->withErrors(['evaluator_id' => 'Tiada evaluator aktif untuk diubah.']);
        }

        $evaluator = $this->validatedEvaluator($request);
        if ($evaluator instanceof RedirectResponse) {
            return $evaluator;
        }

        if ((int) $activeAssignment->evaluator_id === (int) $evaluator->id) {
            return back()->withErrors(['evaluator_id' => 'Evaluator yang dipilih sama dengan evaluator aktif semasa.']);
        }

        try {
            DB::transaction(function () use ($activeAssignment, $submission, $evaluator, $request) {
                $this->cancelAssignmentRecord($activeAssignment);
                $ok = $this->createAssignment($submission, $evaluator, $request->user()?->id);
                if (!$ok) {
                    throw new RuntimeException('Reassign create failed');
                }
            });
        } catch (RuntimeException $exception) {
            return back()->withErrors(['evaluator_id' => 'Gagal menukar evaluator. Sila cuba semula.']);
        }

        return back()->with('success', 'Evaluator berjaya ditukar.');
    }

    public function cancelAssignment(Submission $submission): RedirectResponse
    {
        $activeAssignment = $this->activeAssignment($submission);
        if (!$activeAssignment) {
            return back()->withErrors(['evaluator_id' => 'Tiada evaluator aktif untuk dibatalkan.']);
        }

        DB::transaction(function () use ($activeAssignment) {
            $this->cancelAssignmentRecord($activeAssignment);
        });

        return back()->with('success', 'Penugasan evaluator dibatalkan.');
    }

    protected function validatedEvaluator(Request $request): User|RedirectResponse
    {
        $validated = $request->validate([
            'evaluator_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $evaluator = User::query()
            ->where('id', $validated['evaluator_id'])
            ->where('role', UserRole::Evaluator->value)
            ->first();

        if (!$evaluator) {
            return back()->withErrors(['evaluator_id' => 'Evaluator tidak sah.']);
        }

        if (!$evaluator->canTakeAssignment()) {
            return back()->withErrors(['evaluator_id' => 'Evaluator tidak tersedia atau beban tugas telah penuh.']);
        }

        return $evaluator;
    }

    protected function activeAssignment(Submission $submission): ?SubmissionEvaluatorAssignment
    {
        return $submission->evaluatorAssignments()
            ->whereIn('status', [
                SubmissionEvaluatorAssignment::STATUS_ASSIGNED,
                SubmissionEvaluatorAssignment::STATUS_ACCEPTED,
            ])
            ->latest('assigned_at')
            ->first();
    }

    protected function cancelAssignmentRecord(SubmissionEvaluatorAssignment $assignment): void
    {
        $assignment->update([
            'status' => SubmissionEvaluatorAssignment::STATUS_CANCELLED,
            'active_assignment_key' => null,
            'completed_at' => now(),
        ]);

        $evaluator = $assignment->evaluator;
        if ($evaluator && (int) $evaluator->current_assignments > 0) {
            $evaluator->decrement('current_assignments');
        }
    }

    protected function createAssignment(Submission $submission, User $evaluator, ?int $assignedBy): bool
    {
        try {
            SubmissionEvaluatorAssignment::create([
                'submission_id' => $submission->id,
                'evaluator_id' => $evaluator->id,
                'assigned_by' => $assignedBy,
                'status' => SubmissionEvaluatorAssignment::STATUS_ASSIGNED,
                'active_assignment_key' => SubmissionEvaluatorAssignment::ACTIVE_KEY,
                'assigned_at' => now(),
            ]);

            $evaluator->increment('current_assignments');
        } catch (QueryException $exception) {
            return false;
        }

        return true;
    }
}
