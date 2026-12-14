<?php

namespace Database\Seeders;

use App\Models\ChordTip;
use Illuminate\Database\Seeder;

class ChordTipSeeder extends Seeder
{
    public function run(): void
    {
        $tips = [
            ['Cadd9', 'x32033 021034 1', 'basic', 'Keep fingers 3 and 4 still when you switch to G. Only two fingers move.'],
            ['G', '320003 210003 1', 'basic', 'This three finger G makes the change to C and Em much faster.'],
            ['Em7', '022030 012030 1', 'basic', 'Sounds soft and open. Use it in place of Em in slow songs.'],
            ['Dsus2', 'xx0230 000130 1', 'basic', 'Lift the finger from the first string of D. Great for D to Dsus2 movement.'],
            ['F', '133211 134211 1', 'advanced', 'The barre chord. Roll your first finger a little to its side so all strings ring.'],
        ];

        foreach ($tips as [$name, $shape, $level, $tip]) {
            ChordTip::create(compact('name', 'shape', 'level', 'tip'));
        }
    }
}
