<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'business_id',
        'title',
        'type',
        'slug',
        'share_code',
        'active',
        'config',
    ];

    public function responses()
    {
        return $this->hasMany(Response::class);
    }


    public function business()
    {
        return $this->belongsTo(Business::class);
    }
    
    public function question()
    {
        return $this->belongsTo(Question::class);
    }

}
