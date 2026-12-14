<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CollectionResource;
use App\Models\Collection;

class CollectionController extends Controller
{
    public function index()
    {
        return CollectionResource::collection(Collection::withCount('songs')->latest()->get());
    }

    public function show(Collection $collection)
    {
        $collection->loadCount('songs');
        $collection->load(['songs' => fn ($query) => $query->where('is_published', true)->with(['artist', 'genre'])]);

        return new CollectionResource($collection);
    }
}
