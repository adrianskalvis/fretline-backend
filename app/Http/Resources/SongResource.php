<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

// Pilna dziesma: saraksta lauki un akordi, strumming, audio, YouTube.
class SongResource extends SongListResource
{
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'sheet' => $this->sheet,
            'strumming' => $this->strumming,
            'audio_url' => $this->audio ? asset('storage/'.$this->audio) : null,
            'youtube_url' => $this->youtube_url,
        ]);
    }
}
