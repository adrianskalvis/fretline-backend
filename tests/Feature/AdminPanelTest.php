<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    // Katra admin paneļa sadaļa atveras: saraksts, jauna ieraksta forma un rediģēšana.
    public function test_admin_can_open_every_resource_page(): void
    {
        $admin = User::where('is_admin', true)->first();

        foreach (['genres', 'artists', 'songs', 'collections', 'courses', 'chord-tips'] as $resource) {
            $this->actingAs($admin)->get("/admin/{$resource}")->assertOk();
            $this->actingAs($admin)->get("/admin/{$resource}/create")->assertOk();
            $this->actingAs($admin)->get("/admin/{$resource}/1/edit")->assertOk();
        }
    }
}
