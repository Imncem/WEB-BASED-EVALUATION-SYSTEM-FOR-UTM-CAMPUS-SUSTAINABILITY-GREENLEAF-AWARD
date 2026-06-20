<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = [
        'submission_id',
        'evaluator_id',
        'scores',
        'total_score',
        'evaluated_at',
    ];

    protected $casts = [
        'scores' => 'array',
        'evaluated_at' => 'datetime',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }
}
