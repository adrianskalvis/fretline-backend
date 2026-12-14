<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'topic' => $this->topic,
            'level' => $this->level,
            'teacher' => $this->teacher,
            'cover_url' => $this->cover ? asset('storage/'.$this->cover) : null,
            'lessons_count' => $this->lessons_count ?? 0,
            'total_minutes' => (int) ($this->lessons_sum_minutes ?? 0),
            'lessons' => $this->whenLoaded('lessons', fn () => $this->lessons->map(fn ($lesson) => [
                'id' => $lesson->id,
                'position' => $lesson->position,
                'title' => $lesson->title,
                'minutes' => $lesson->minutes,
            ])),
        ];
    }
}
