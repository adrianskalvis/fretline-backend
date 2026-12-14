<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    public const TOPICS = [
        'Basics and Theory',
        'Chords and Progressions',
        'Strumming and Rhythm',
        'Techniques',
        'Songs',
    ];

    protected $fillable = ['title', 'description', 'topic', 'level', 'teacher', 'cover', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('position');
    }
}
