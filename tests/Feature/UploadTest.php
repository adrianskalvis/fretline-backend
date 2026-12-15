<?php

namespace Tests\Feature;

use App\Filament\Resources\Songs\Pages\CreateSong;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class UploadTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function songForm(array $files): array
    {
        return [
            'title' => 'Test song',
            'artist_id' => Artist::first()->id,
            'genre_id' => Genre::first()->id,
            'difficulty' => 'beginner',
            'capo' => 0,
            'tuning' => 'Standard',
            'sheet' => "[Verse]\nC        G\nla la la",
            ...$files,
        ];
    }

    public function test_admin_can_add_a_song_with_cover_and_14_mb_audio(): void
    {
        Storage::fake('public');
        $this->actingAs(User::where('is_admin', true)->first());

        Livewire::test(CreateSong::class)
            ->fillForm($this->songForm([
                'cover' => UploadedFile::fake()->image('cover.jpg', 600, 600),
                'audio' => UploadedFile::fake()->create('demo.mp3', 14000, 'audio/mpeg'),
            ]))
            ->call('create')
            ->assertHasNoFormErrors();

        $song = Song::where('title', 'Test song')->first();
        Storage::disk('public')->assertExists($song->cover);
        Storage::disk('public')->assertExists($song->audio);

        $this->getJson("/api/songs/{$song->id}")
            ->assertJsonPath('data.cover_url', asset('storage/'.$song->cover))
            ->assertJsonPath('data.audio_url', asset('storage/'.$song->audio));
    }

    public function test_heic_cover_is_rejected(): void
    {
        Storage::fake('public');
        $this->actingAs(User::where('is_admin', true)->first());

        Livewire::test(CreateSong::class)
            ->fillForm($this->songForm([
                'cover' => UploadedFile::fake()->create('photo.heic', 500, 'image/heic'),
            ]))
            ->call('create')
            ->assertHasFormErrors(['cover']);
    }
}
