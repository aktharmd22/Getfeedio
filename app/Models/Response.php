<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    protected $fillable = [
        'question_id',
        'value',
        'meta'
    ];

    protected $casts = [
        'value' => 'array',
        'meta' => 'array'
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
