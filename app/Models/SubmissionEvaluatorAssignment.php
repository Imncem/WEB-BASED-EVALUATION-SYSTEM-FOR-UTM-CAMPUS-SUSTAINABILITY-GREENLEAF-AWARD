<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionEvaluatorAssignment extends Model
{
    public const STATUS_ASSIGNED = 'assigned';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';
    public const ACTIVE_KEY = 'active';

    protected $fillable = [
        'submission_id',
        'evaluator_id',
        'assigned_by',
        'status',
        'active_assignment_key',
        'assigned_at',
        'accepted_at',
        'completed_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'accepted_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function submissionEvaluation()
    {
        return $this->hasOne(SubmissionEvaluation::class, 'assignment_id');
    }
}
