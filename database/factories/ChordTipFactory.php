<?php

namespace Database\Factories;

use App\Models\ChordTip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChordTip>
 */
class ChordTipFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'C',
            'shape' => 'x32010 032010 1',
            'level' => 'basic',
            'tip' => fake()->sentence(),
        ];
    }
}
