<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'category',
        'brand_color',
        'logo_path',
        'welcome_message',
        'thank_you_message',
        'timezone',
    ];

    /**
     * Relationship: Business belongs to one User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: Business has many Questions
     */
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
