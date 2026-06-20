<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionEvaluation extends Model
{
    protected $fillable = [
        'submission_id',
        'assignment_id',
        'evaluator_id',
        'status',
        'rubric_selections',
        'section_totals',
        'total_score',
        'max_score',
        'submitted_at',
    ];

    protected $casts = [
        'rubric_selections' => 'array',
        'section_totals' => 'array',
        'total_score' => 'decimal:2',
        'max_score' => 'decimal:2',
        'submitted_at' => 'datetime',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function assignment()
    {
        return $this->belongsTo(SubmissionEvaluatorAssignment::class, 'assignment_id');
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }
}
