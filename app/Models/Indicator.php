<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Indicator extends Model
{
    protected $fillable = [
        'submission_id',
        'section_id',
        'indicator_key',
        'title',
        'response_type',
        'response',
        'items',
        'sdg_tag',
        'comment',
        'max_score',
        'sort_order',
    ];

    protected $casts = [
        'items' => 'array',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function evidence()
    {
        return $this->hasMany(Evidence::class);
    }
}
