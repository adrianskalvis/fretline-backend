<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LessonResource;
use App\Models\Lesson;

class LessonController extends Controller
{
    public function show(Lesson $lesson)
    {
        abort_unless($lesson->course->is_published, 404);

        return new LessonResource($lesson->load(['course', 'song']));
    }
}
