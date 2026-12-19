<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_the_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_signed_in_user_can_view_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('dash-hero-stats')
            ->assertSee('search-modal-overlay')
            ->assertSee('drawer-closed-right');
    }

    public function test_user_can_update_their_dashboard_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch('/profile/update', ['name' => 'Updated Name'])
            ->assertRedirect();

        $this->assertSame('Updated Name', $user->fresh()->name);
    }
}
