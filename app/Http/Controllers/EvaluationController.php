<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Submission;
use App\Models\SubmissionEvaluation;
use App\Models\SubmissionEvaluatorAssignment;
use App\Models\User;
use App\Services\UtmcsMarkingSchemaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EvaluationController extends Controller
{
    public function __construct(
        protected UtmcsMarkingSchemaService $markingSchemaService
    ) {
    }

    protected function currentUser(): ?User
    {
        return auth()->user();
    }

    public function index(): View
    {
        $user = $this->currentUser();
        abort_unless(in_array($user?->roleValue(), [UserRole::Admin->value, UserRole::Evaluator->value], true), 403);

        $submissions = Submission::query()
            ->with(['evaluatorAssignments' => fn ($query) => $query->with('submissionEvaluation')->latest('assigned_at')])
            ->when($user?->roleValue() === UserRole::Evaluator->value, function ($query) use ($user) {
                $query->whereHas('evaluatorAssignments', function ($assignmentQuery) use ($user) {
                    $assignmentQuery
                        ->where('evaluator_id', $user?->id)
                        ->whereIn('status', [
                            SubmissionEvaluatorAssignment::STATUS_ASSIGNED,
                            SubmissionEvaluatorAssignment::STATUS_ACCEPTED,
                            SubmissionEvaluatorAssignment::STATUS_COMPLETED,
                        ]);
                });
            })
            ->orderByDesc('created_at')
            ->get();

        return view('evaluator.index', [
            'submissions' => $submissions,
        ]);
    }

    public function redirectToFirstSection(Submission $submission): RedirectResponse
    {
        $firstSection = $this->markingSchemaService->firstSectionSlug();
        abort_unless($firstSection !== null, 404, 'No marking sections configured.');

        return redirect()->route('evaluator.evaluations.show', [
            'submission' => $submission,
            'sectionSlug' => $firstSection,
        ]);
    }

    public function showSection(Submission $submission, string $sectionSlug): View
    {
        $user = $this->currentUser();
        abort_unless(in_array($user?->roleValue(), [UserRole::Admin->value, UserRole::Evaluator->value], true), 403);

        $assignment = $this->resolveAssignment($submission, $user, true);
        $submission->load(['indicators.evidence', 'submissionEvaluations.evaluator']);
        $evaluation = $this->loadOrCreateEvaluation($submission, $assignment);

        $orderedSections = $this->markingSchemaService->orderedSections();
        $currentSection = $this->markingSchemaService->sectionPageViewModel(
            $sectionSlug,
            $submission,
            $evaluation->rubric_selections ?? []
        );
        $summary = $this->markingSchemaService->evaluationSummary($evaluation->rubric_selections ?? []);

        return view('evaluator.evaluate_section', [
            'submission' => $submission,
            'assignment' => $assignment,
            'evaluation' => $evaluation,
            'currentSection' => $currentSection,
            'orderedSections' => $orderedSections,
            'sectionSummaries' => $summary['section_totals'],
            'summary' => $summary,
            'currentUser' => $user,
            'previousSectionSlug' => $this->previousSectionSlug($orderedSections, $sectionSlug),
            'nextSectionSlug' => $this->nextSectionSlug($orderedSections, $sectionSlug),
            'allSectionsCompleted' => $this->allSectionsCompleted($summary['section_totals'] ?? []),
        ]);
    }

    public function saveDraftSection(Request $request, Submission $submission, string $sectionSlug): RedirectResponse
    {
        $user = $this->currentUser();
        abort_unless($user?->roleValue() === UserRole::Evaluator->value, 403);

        $assignment = $this->resolveAssignment($submission, $user, false);
        $evaluation = $this->loadOrCreateEvaluation($submission, $assignment);

        [$currentSelections, $selectionErrors] = $this->markingSchemaService->validateSelectionsForSections(
            $request->input('rubrics', []),
            [$sectionSlug],
            false
        );

        if (!empty($selectionErrors)) {
            throw ValidationException::withMessages($selectionErrors);
        }

        $mergedSelections = array_replace($evaluation->rubric_selections ?? [], $currentSelections);
        $summary = $this->markingSchemaService->evaluationSummary($mergedSelections);

        $evaluation->update([
            'status' => 'draft',
            'rubric_selections' => $mergedSelections,
            'section_totals' => $summary['section_totals'],
            'total_score' => $summary['total_score'],
            'max_score' => $summary['max_score'],
            'submitted_at' => null,
        ]);

        return redirect()
            ->route('evaluator.evaluations.show', ['submission' => $submission, 'sectionSlug' => $sectionSlug])
            ->with('success', 'Draft section saved.');
    }

    public function submitFinal(Request $request, Submission $submission, string $sectionSlug): RedirectResponse
    {
        $user = $this->currentUser();
        abort_unless($user?->roleValue() === UserRole::Evaluator->value, 403);

        $assignment = $this->resolveAssignment($submission, $user, false);
        $evaluation = $this->loadOrCreateEvaluation($submission, $assignment);
        $orderedSections = $this->markingSchemaService->orderedSections();
        $lastSectionSlug = collect($orderedSections)->last()['slug'] ?? null;
        abort_unless($lastSectionSlug === $sectionSlug, 403, 'Final submit is only allowed from the last section.');

        [$currentSelections, $selectionErrors] = $this->markingSchemaService->validateSelectionsForSections(
            $request->input('rubrics', []),
            [$sectionSlug],
            false
        );

        if (!empty($selectionErrors)) {
            throw ValidationException::withMessages($selectionErrors);
        }

        $mergedSelections = array_replace($evaluation->rubric_selections ?? [], $currentSelections);
        [$normalizedSelections, $finalErrors] = $this->markingSchemaService->validateSelections(
            $mergedSelections,
            $this->markingSchemaService->mergedSectionDefinitions(),
            true
        );

        if (!empty($finalErrors)) {
            throw ValidationException::withMessages($finalErrors);
        }

        $summary = $this->markingSchemaService->evaluationSummary($normalizedSelections);

        DB::transaction(function () use ($assignment, $evaluation, $normalizedSelections, $summary, $submission, $user) {
            $evaluation->update([
                'status' => 'submitted',
                'rubric_selections' => $normalizedSelections,
                'section_totals' => $summary['section_totals'],
                'total_score' => $summary['total_score'],
                'max_score' => $summary['max_score'],
                'submitted_at' => now(),
            ]);

            $assignment->update([
                'status' => SubmissionEvaluatorAssignment::STATUS_COMPLETED,
                'active_assignment_key' => null,
                'accepted_at' => $assignment->accepted_at ?: now(),
                'completed_at' => now(),
            ]);

            if ((int) $user->current_assignments > 0) {
                $user->decrement('current_assignments');
            }

            $submission->update([
                'status' => 'reviewed',
                'reviewed_at' => now(),
            ]);
        });

        return redirect()
            ->route('evaluator.index')
            ->with('success', 'Evaluation submitted.');
    }

    public function create(Submission $submission): RedirectResponse
    {
        return $this->redirectToFirstSection($submission);
    }

    protected function loadOrCreateEvaluation(Submission $submission, SubmissionEvaluatorAssignment $assignment): SubmissionEvaluation
    {
        return SubmissionEvaluation::firstOrCreate(
            [
                'submission_id' => $submission->id,
                'assignment_id' => $assignment->id,
            ],
            [
                'evaluator_id' => $assignment->evaluator_id,
                'status' => 'draft',
                'rubric_selections' => [],
                'section_totals' => [],
                'total_score' => 0,
                'max_score' => 0,
            ]
        );
    }

    protected function resolveAssignment(Submission $submission, ?User $user, bool $allowAdminView): SubmissionEvaluatorAssignment
    {
        if ($user?->roleValue() === UserRole::Evaluator->value) {
            $assignment = $submission->evaluatorAssignments()
                ->where('evaluator_id', $user->id)
                ->whereIn('status', [
                    SubmissionEvaluatorAssignment::STATUS_ASSIGNED,
                    SubmissionEvaluatorAssignment::STATUS_ACCEPTED,
                    SubmissionEvaluatorAssignment::STATUS_COMPLETED,
                ])
                ->latest('assigned_at')
                ->first();

            abort_unless($assignment !== null, 403);

            if ($assignment->status === SubmissionEvaluatorAssignment::STATUS_ASSIGNED) {
                $assignment->update([
                    'status' => SubmissionEvaluatorAssignment::STATUS_ACCEPTED,
                    'active_assignment_key' => SubmissionEvaluatorAssignment::ACTIVE_KEY,
                    'accepted_at' => now(),
                ]);
            }

            return $assignment;
        }

        abort_unless($allowAdminView && $user?->roleValue() === UserRole::Admin->value, 403);

        $assignment = $submission->evaluatorAssignments()
            ->whereIn('status', [
                SubmissionEvaluatorAssignment::STATUS_ASSIGNED,
                SubmissionEvaluatorAssignment::STATUS_ACCEPTED,
                SubmissionEvaluatorAssignment::STATUS_COMPLETED,
            ])
            ->latest('assigned_at')
            ->first();

        abort_unless($assignment !== null, 404, 'No evaluator assignment found for this submission.');

        return $assignment;
    }

    protected function previousSectionSlug(array $orderedSections, string $currentSlug): ?string
    {
        $index = collect($orderedSections)->search(fn (array $section) => $section['slug'] === $currentSlug);

        if ($index === false || $index === 0) {
            return null;
        }

        return $orderedSections[$index - 1]['slug'] ?? null;
    }

    protected function nextSectionSlug(array $orderedSections, string $currentSlug): ?string
    {
        $index = collect($orderedSections)->search(fn (array $section) => $section['slug'] === $currentSlug);

        if ($index === false) {
            return null;
        }

        return $orderedSections[$index + 1]['slug'] ?? null;
    }

    protected function allSectionsCompleted(array $sectionTotals): bool
    {
        return collect($sectionTotals)->every(function (array $section) {
            return (int) ($section['completed_count'] ?? 0) >= (int) ($section['total_count'] ?? 0);
        });
    }
}
