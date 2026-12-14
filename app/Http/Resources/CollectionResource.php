<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CollectionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'cover_url' => $this->cover ? asset('storage/'.$this->cover) : null,
            'songs_count' => $this->songs_count ?? 0,
            'songs' => SongListResource::collection($this->whenLoaded('songs')),
        ];
    }
}
