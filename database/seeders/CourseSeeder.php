<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Song;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $first = Course::create([
            'title' => 'First 10 Minutes with a Guitar',
            'description' => "Hold the guitar, tune it and play your first chords.\nNo notes to read, only your hands and your ears.",
            'topic' => 'Basics and Theory',
            'level' => 'absolute_beginner',
            'teacher' => 'Fretline',
            'cover' => 'songs/cover-lake.svg',
        ]);
        $this->lessons($first, [
            ['Holding the guitar', 4, null, "Sit on a chair without arms. Rest the guitar on your right leg.\nKeep your back straight and your left wrist loose.\nThe neck points a little up, not down to the floor."],
            ['Tuning with the Tuner', 5, null, "Open the Tuner section and press Start.\nPlay one string at a time, from the thick low E to the thin high E.\nTurn the peg slowly until the needle stops in the middle and turns green."],
            ['Your first chord: Em', 6, 'Em', "Put your second finger on the fifth string, second fret.\nPut your third finger on the fourth string, second fret.\nStrum all six strings slowly, down and down again."],
            ['Two chords: Em and G', 7, 'Em, G', "Play Em four times, then G four times.\nMove only the fingers that need to move.\nGo slowly. Speed comes by itself after a few days."],
        ], 'Oh! Susanna');

        $strum = Course::create([
            'title' => 'Strumming Basics',
            'description' => "Down and up strums, steady time and your first patterns.\nUse the song metronome to keep the beat.",
            'topic' => 'Strumming and Rhythm',
            'level' => 'beginner',
            'teacher' => 'Fretline',
            'cover' => 'songs/cover-forest.svg',
        ]);
        $this->lessons($strum, [
            ['Down strums on every beat', 5, 'C, G', "Count 1 2 3 4 out loud and strum down on every number.\nKeep your wrist loose like you shake water from your hand."],
            ['Adding up strums', 6, 'C, G', "Now strum down on the numbers and up on the 'and': 1 and 2 and 3 and 4 and.\nThe hand never stops moving, even when it misses the strings."],
            ['The pattern D DU UDU', 8, 'Am, C, G', "This is the most common pattern in pop and folk songs.\nSay it slowly: down, down up, up down up.\nPlay it on one chord until it feels easy, then change chords."],
            ['Play a whole song', 10, 'Am, G, C, D', "Open Scarborough Fair from Songs.\nStart the metronome at 70 BPM and play the pattern through the verse.\nWhen it works, move the tempo up by 5."],
        ], 'Scarborough Fair');
    }

    /** Izveido nodarbības pēc kārtas un pēdējai pievieno prakses dziesmu. */
    private function lessons(Course $course, array $lessons, string $songTitle): void
    {
        $song = Song::where('title', $songTitle)->first();
        foreach ($lessons as $i => [$title, $minutes, $chords, $content]) {
            $course->lessons()->create([
                'position' => $i + 1,
                'title' => $title,
                'minutes' => $minutes,
                'chords' => $chords,
                'content' => $content,
                'song_id' => $i === count($lessons) - 1 ? $song?->id : null,
            ]);
        }
    }
}
