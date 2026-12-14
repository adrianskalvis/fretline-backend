<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Administrators admin panelim. Parole tikai lokālai lietošanai.
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@fretline.test',
            'password' => 'password',
            'is_admin' => true,
        ]);

        $this->call([
            SongSeeder::class,
            CourseSeeder::class,
            ChordTipSeeder::class,
        ]);
    }
}
