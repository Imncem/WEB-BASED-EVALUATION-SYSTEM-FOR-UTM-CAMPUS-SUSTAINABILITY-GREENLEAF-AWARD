<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'ptj_name',
        'dean_name',
        'vot_number',
        'faculty_details',
        'notes',
        'submitted_at',
        'reviewed_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function indicators()
    {
        return $this->hasMany(Indicator::class);
    }

    public function evidence()
    {
        return $this->hasMany(Evidence::class);
    }

    public function evaluationScores()
    {
        return $this->hasMany(EvaluationScore::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    public function evaluatorAssignments()
    {
        return $this->hasMany(SubmissionEvaluatorAssignment::class);
    }

    public function submissionEvaluations()
    {
        return $this->hasMany(SubmissionEvaluation::class);
    }
}
