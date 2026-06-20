<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evidence extends Model
{
    protected $table = 'evidence';

    protected $fillable = [
        'submission_id',
        'indicator_id',
        'uploaded_by',
        'filename',
        'path',
        'url',
        'description',
        'mime_type',
        'size',
        'evidence_type',
    ];

    public function indicator()
    {
        return $this->belongsTo(Indicator::class);
    }

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
