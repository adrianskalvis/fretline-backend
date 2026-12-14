<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CollectionResource;
use App\Http\Resources\CourseResource;
use App\Http\Resources\SongListResource;
use App\Models\Collection;
use App\Models\Course;
use App\Models\Song;

// Songs sākumlapai viss vienā pieprasījumā.
class HomeController extends Controller
{
    public function __invoke()
    {
        $songs = Song::with(['artist', 'genre'])->where('is_published', true);
        $featured = (clone $songs)->where('is_featured', true)->latest()->first();

        return ['data' => [
            'featured' => $featured ? new SongListResource($featured) : null,
            'popular' => SongListResource::collection((clone $songs)->orderByDesc('views')->take(6)->get()),
            'newest' => SongListResource::collection((clone $songs)->latest()->take(6)->get()),
            'collections' => CollectionResource::collection(Collection::withCount('songs')->latest()->take(4)->get()),
            'courses' => CourseResource::collection(
                Course::where('is_published', true)->withCount('lessons')->withSum('lessons', 'minutes')->latest()->take(4)->get()
            ),
        ]];
    }
}
