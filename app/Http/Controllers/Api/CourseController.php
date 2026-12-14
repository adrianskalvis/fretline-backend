<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::where('is_published', true)
            ->withCount('lessons')
            ->withSum('lessons', 'minutes')
            ->latest()
            ->get();

        return CourseResource::collection($courses);
    }

    public function show(Course $course)
    {
        abort_unless($course->is_published, 404);
        $course->loadCount('lessons')->loadSum('lessons', 'minutes')->load('lessons');

        return new CourseResource($course);
    }
}
