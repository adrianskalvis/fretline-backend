<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = ['course_id', 'position', 'title', 'content', 'minutes', 'video_url', 'image', 'audio', 'chords', 'song_id'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function song(): BelongsTo
    {
        return $this->belongsTo(Song::class);
    }
}
