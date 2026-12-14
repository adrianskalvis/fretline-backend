<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Iepriekšējā un nākamā nodarbība tajā pašā kursā.
        $siblings = $this->course->lessons()->pluck('id')->all();
        $index = array_search($this->id, $siblings);

        return [
            'id' => $this->id,
            'course' => ['id' => $this->course->id, 'title' => $this->course->title],
            'position' => $this->position,
            'title' => $this->title,
            'content' => $this->content,
            'minutes' => $this->minutes,
            'video_url' => $this->video_url,
            'image_url' => $this->image ? asset('storage/'.$this->image) : null,
            'audio_url' => $this->audio ? asset('storage/'.$this->audio) : null,
            'chords' => $this->chords ? array_map('trim', explode(',', $this->chords)) : [],
            'song' => $this->song ? ['id' => $this->song->id, 'title' => $this->song->title] : null,
            'prev_id' => $siblings[$index - 1] ?? null,
            'next_id' => $siblings[$index + 1] ?? null,
        ];
    }
}
