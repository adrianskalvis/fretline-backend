<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Dziesma sarakstam: bez akordu teksta, lai atbilde ir maza.
class SongListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'artist' => ['id' => $this->artist->id, 'name' => $this->artist->name],
            'genre' => $this->genre?->name,
            'difficulty' => $this->difficulty,
            'key' => $this->key,
            'capo' => $this->capo,
            'tuning' => $this->tuning,
            'tempo' => $this->tempo,
            'year' => $this->year,
            'cover_url' => $this->cover ? asset('storage/'.$this->cover) : null,
            'views' => $this->views,
            'is_featured' => $this->is_featured,
        ];
    }
}
