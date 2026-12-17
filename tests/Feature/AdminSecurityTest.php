<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AdminSecurityTest extends TestCase
{
    private function admin(): User
    {
        return User::where('email', 'admin@subicgetaway.com')->firstOrFail();
    }

    public function test_admin_pages_are_not_cached_by_the_browser(): void
    {
        $response = $this->actingAs($this->admin())->get('/admin');

        $response->assertOk();
        $response->assertHeader('Pragma', 'no-cache');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_signing_out_invalidates_the_authenticated_session(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/logout')
            ->assertRedirect('/admin/login');

        $this->assertGuest();
    }
}
