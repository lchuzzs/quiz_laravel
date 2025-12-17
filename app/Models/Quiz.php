<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'time_limit', // в минутах
        'total_points',
        'is_published',
        'cover_image',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function getMaxScoreAttribute()
    {
        return $this->questions->sum('points');
    }

    public function getQuestionCountAttribute()
    {
        return $this->questions()->count();
    }
}