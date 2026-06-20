<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Submission;
use App\Models\SubmissionEvaluation;
use App\Models\SubmissionEvaluatorAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvaluatorRubricEvaluationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('utmcs.sections', [
            [
                'name' => 'BAHAGIAN 2: ELEMEN PENGURUSAN',
                'slug' => 'pengurusan',
                'description' => null,
                'max_score' => 20,
                'indicators' => [
                    [
                        'key' => 'pengurusan_2_1_1',
                        'title' => '2.1.1 Soalan ujian',
                        'response_type' => 'yes_no',
                    ],
                    [
                        'key' => 'pengurusan_2_1_2',
                        'title' => '2.1.2 Soalan ujian kedua',
                        'response_type' => 'yes_no',
                    ],
                ],
            ],
        ]);

        config()->set('utmcs_marking.sections', [
            'pengurusan' => [
                'order' => 2,
                'label' => 'BAHAGIAN 2: ELEMEN PENGURUSAN',
                'subsections' => [
                    '2.1 Polisi dan Organisasi Kelestarian' => [
                        '2.1.1' => [
                            'code' => '2.1.1',
                            'question' => '2.1.1 Soalan ujian',
                            'max' => 3,
                            'options' => [
                                ['code' => 'p211_0', 'label' => 'Tidak', 'score' => 0],
                                ['code' => 'p211_3', 'label' => 'Ya', 'score' => 3],
                            ],
                        ],
                        '2.1.2' => [
                            'code' => '2.1.2',
                            'question' => '2.1.2 Soalan ujian kedua',
                            'max' => 2,
                            'options' => [
                                ['code' => 'p212_0', 'label' => 'Tidak', 'score' => 0],
                                ['code' => 'p212_2', 'label' => 'Ya', 'score' => 2],
                            ],
                        ],
                    ],
                ],
                'max' => 5,
                'indicators' => [
                    'pengurusan_2_1_1' => [
                        'code' => '2.1.1',
                        'max' => 3,
                        'options' => [
                            ['code' => 'p211_0', 'label' => 'Tidak', 'score' => 0],
                            ['code' => 'p211_3', 'label' => 'Ya', 'score' => 3],
                        ],
                    ],
                    'pengurusan_2_1_2' => [
                        'code' => '2.1.2',
                        'max' => 2,
                        'options' => [
                            ['code' => 'p212_0', 'label' => 'Tidak', 'score' => 0],
                            ['code' => 'p212_2', 'label' => 'Ya', 'score' => 2],
                        ],
                    ],
                ],
                'marking_code_map' => [],
            ],
        ]);
    }

    public function test_only_assigned_evaluator_can_open_evaluation_screen(): void
    {
        $submission = $this->makeSubmission();
        $assignedEvaluator = User::factory()->create([
            'role' => UserRole::Evaluator->value,
            'is_available' => true,
            'max_assignments' => 5,
            'current_assignments' => 1,
        ]);
        $otherEvaluator = User::factory()->create([
            'role' => UserRole::Evaluator->value,
            'is_available' => true,
            'max_assignments' => 5,
            'current_assignments' => 0,
        ]);

        SubmissionEvaluatorAssignment::create([
            'submission_id' => $submission->id,
            'evaluator_id' => $assignedEvaluator->id,
            'assigned_by' => null,
            'status' => SubmissionEvaluatorAssignment::STATUS_ASSIGNED,
            'active_assignment_key' => SubmissionEvaluatorAssignment::ACTIVE_KEY,
            'assigned_at' => now(),
        ]);

        $this->actingAs($otherEvaluator)
            ->get(route('evaluator.evaluations.show', ['submission' => $submission, 'sectionSlug' => 'pengurusan']))
            ->assertForbidden();

        $this->actingAs($assignedEvaluator)
            ->get(route('evaluator.evaluations.show', ['submission' => $submission, 'sectionSlug' => 'pengurusan']))
            ->assertOk();
    }

    public function test_draft_save_recalculates_totals_server_side(): void
    {
        [$submission, $evaluator, $assignment] = $this->assignedSubmission();

        $this->actingAs($evaluator)
            ->post(route('evaluator.evaluations.saveDraft', ['submission' => $submission, 'sectionSlug' => 'pengurusan']), [
                'rubrics' => [
                    'pengurusan_2_1_1' => [
                        'marking_code' => 'p211_3',
                        'comment' => 'Lengkap.',
                    ],
                    'pengurusan_2_1_2' => [
                        'marking_code' => 'p212_0',
                        'comment' => 'Tiada.',
                    ],
                ],
            ])
            ->assertRedirect(route('evaluator.evaluations.show', ['submission' => $submission, 'sectionSlug' => 'pengurusan']));

        $evaluation = SubmissionEvaluation::where('assignment_id', $assignment->id)->firstOrFail();

        $this->assertSame('draft', $evaluation->status);
        $this->assertSame('3.00', $evaluation->total_score);
        $this->assertSame('5.00', $evaluation->max_score);
        $this->assertEquals(3.0, $evaluation->section_totals['pengurusan']['score']);
        $this->assertSame('Lengkap.', $evaluation->rubric_selections['pengurusan_2_1_1']['comment']);
    }

    public function test_submit_requires_all_marked_indicators(): void
    {
        [$submission, $evaluator] = $this->assignedSubmission();

        $this->actingAs($evaluator)
            ->post(route('evaluator.evaluations.submit', ['submission' => $submission, 'sectionSlug' => 'pengurusan']), [
                'rubrics' => [
                    'pengurusan_2_1_1' => [
                        'marking_code' => 'p211_3',
                    ],
                ],
            ])
            ->assertSessionHasErrors(['rubrics.pengurusan_2_1_2.marking_code']);
    }

    public function test_submit_completes_assignment_and_reviews_submission(): void
    {
        [$submission, $evaluator, $assignment] = $this->assignedSubmission();

        $this->actingAs($evaluator)
            ->post(route('evaluator.evaluations.submit', ['submission' => $submission, 'sectionSlug' => 'pengurusan']), [
                'rubrics' => [
                    'pengurusan_2_1_1' => [
                        'marking_code' => 'p211_3',
                        'comment' => 'Baik.',
                    ],
                    'pengurusan_2_1_2' => [
                        'marking_code' => 'p212_2',
                        'comment' => 'Lengkap.',
                    ],
                ],
            ])
            ->assertRedirect(route('evaluator.index'));

        $evaluation = SubmissionEvaluation::where('assignment_id', $assignment->id)->firstOrFail();
        $assignment->refresh();
        $submission->refresh();
        $evaluator->refresh();

        $this->assertSame('submitted', $evaluation->status);
        $this->assertNotNull($evaluation->submitted_at);
        $this->assertSame(SubmissionEvaluatorAssignment::STATUS_COMPLETED, $assignment->status);
        $this->assertNull($assignment->active_assignment_key);
        $this->assertSame('reviewed', $submission->status);
        $this->assertSame(0, (int) $evaluator->current_assignments);
    }

    protected function assignedSubmission(): array
    {
        $submission = $this->makeSubmission();
        $evaluator = User::factory()->create([
            'role' => UserRole::Evaluator->value,
            'is_available' => true,
            'max_assignments' => 5,
            'current_assignments' => 1,
        ]);

        $assignment = SubmissionEvaluatorAssignment::create([
            'submission_id' => $submission->id,
            'evaluator_id' => $evaluator->id,
            'assigned_by' => null,
            'status' => SubmissionEvaluatorAssignment::STATUS_ASSIGNED,
            'active_assignment_key' => SubmissionEvaluatorAssignment::ACTIVE_KEY,
            'assigned_at' => now(),
        ]);

        return [$submission, $evaluator, $assignment];
    }

    protected function makeSubmission(): Submission
    {
        $ptj = User::factory()->create([
            'role' => UserRole::Ptj->value,
        ]);

        return Submission::create([
            'user_id' => $ptj->id,
            'status' => 'submitted',
            'ptj_name' => 'Fakulti Ujian',
            'dean_name' => 'Dekan Ujian',
            'vot_number' => '1234',
            'faculty_details' => 'Butiran ujian',
        ]);
    }
}
