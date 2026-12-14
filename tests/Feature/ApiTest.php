<?php

namespace Tests\Feature;

use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_home_returns_featured_popular_and_courses(): void
    {
        $this->getJson('/api/home')
            ->assertOk()
            ->assertJsonPath('data.featured.title', 'Scarborough Fair')
            ->assertJsonCount(6, 'data.popular')
            ->assertJsonCount(2, 'data.courses');
    }

    public function test_songs_can_be_searched_and_filtered(): void
    {
        $this->getJson('/api/songs?q=vējiņi')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/songs?difficulty=absolute_beginner')->assertOk()->assertJsonCount(3, 'data');
    }

    public function test_opening_a_song_adds_a_view_and_returns_the_sheet(): void
    {
        $song = Song::where('title', 'Amazing Grace')->first();
        $views = $song->views;

        $this->getJson("/api/songs/{$song->id}")
            ->assertOk()
            ->assertJsonPath('data.strumming', 'D DU DU')
            ->assertJsonStructure(['data' => ['sheet', 'audio_url', 'youtube_url']]);

        $this->assertSame($views + 1, $song->fresh()->views);
    }

    public function test_unpublished_song_is_hidden(): void
    {
        $song = Song::first();
        $song->update(['is_published' => false]);

        $this->getJson("/api/songs/{$song->id}")->assertNotFound();
    }

    public function test_course_and_lesson_navigation(): void
    {
        $course = $this->getJson('/api/courses')->assertOk()->json('data.0');
        $lessons = $this->getJson("/api/courses/{$course['id']}")->assertOk()->json('data.lessons');

        $this->getJson("/api/lessons/{$lessons[1]['id']}")
            ->assertOk()
            ->assertJsonPath('data.prev_id', $lessons[0]['id'])
            ->assertJsonPath('data.next_id', $lessons[2]['id']);
    }

    public function test_only_admins_can_open_the_admin_panel(): void
    {
        $this->get('/admin')->assertRedirect();

        $admin = User::where('is_admin', true)->first();
        $this->actingAs($admin)->get('/admin')->assertOk();

        $visitor = User::factory()->create();
        $this->actingAs($visitor)->get('/admin')->assertForbidden();
    }
}
