<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArtistResource;
use App\Models\Artist;

class ArtistController extends Controller
{
    public function show(Artist $artist)
    {
        $artist->load(['songs' => fn ($query) => $query->where('is_published', true)->with(['artist', 'genre'])]);

        return new ArtistResource($artist);
    }
}
