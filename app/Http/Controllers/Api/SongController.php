<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SongListResource;
use App\Http\Resources\SongResource;
use App\Models\Song;
use Illuminate\Http\Request;

class SongController extends Controller
{
    // GET /api/songs?q=&genre=&difficulty=&key=&sort=popular|new|title
    public function index(Request $request)
    {
        $songs = Song::with(['artist', 'genre'])
            ->where('is_published', true)
            ->when($request->q, function ($query, $q) {
                $query->where(function ($query) use ($q) {
                    $query->where('title', 'like', "%{$q}%")
                        ->orWhereHas('artist', fn ($artist) => $artist->where('name', 'like', "%{$q}%"));
                });
            })
            ->when($request->genre, fn ($query, $genre) => $query->whereHas('genre', fn ($g) => $g->where('name', $genre)))
            ->when($request->difficulty, fn ($query, $difficulty) => $query->where('difficulty', $difficulty))
            ->when($request->key, fn ($query, $key) => $query->where('key', $key));

        match ($request->sort) {
            'popular' => $songs->orderByDesc('views'),
            'title' => $songs->orderBy('title'),
            default => $songs->latest(),
        };

        return SongListResource::collection($songs->get());
    }

    // GET /api/songs/{song}: viena dziesma, skatījumu skaits +1
    public function show(Song $song)
    {
        abort_unless($song->is_published, 404);
        $song->increment('views');

        return new SongResource($song->load(['artist', 'genre']));
    }
}
