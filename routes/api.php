<?php

use App\Http\Controllers\Api\ArtistController;
use App\Http\Controllers\Api\ChordTipController;
use App\Http\Controllers\Api\CollectionController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\GenreController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\LessonController;
use App\Http\Controllers\Api\SongController;
use Illuminate\Support\Facades\Route;

// Publisks API tikai lasīšanai. Ne vairāk kā 60 pieprasījumi minūtē no vienas IP adreses.
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/home', HomeController::class);
    Route::get('/songs', [SongController::class, 'index']);
    Route::get('/songs/{song}', [SongController::class, 'show']);
    Route::get('/genres', [GenreController::class, 'index']);
    Route::get('/artists/{artist}', [ArtistController::class, 'show']);
    Route::get('/collections', [CollectionController::class, 'index']);
    Route::get('/collections/{collection}', [CollectionController::class, 'show']);
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{course}', [CourseController::class, 'show']);
    Route::get('/lessons/{lesson}', [LessonController::class, 'show']);
    Route::get('/chord-tips', [ChordTipController::class, 'index']);
});
