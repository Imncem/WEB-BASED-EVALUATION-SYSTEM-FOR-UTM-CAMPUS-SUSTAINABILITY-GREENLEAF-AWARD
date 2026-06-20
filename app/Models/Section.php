<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'max_score',
        'sort_order',
    ];

    public function indicators()
    {
        return $this->hasMany(Indicator::class);
    }

    public function evaluationScores()
    {
        return $this->hasMany(EvaluationScore::class);
    }
}
