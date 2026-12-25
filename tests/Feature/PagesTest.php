<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login()
    {
        foreach (['redaction', 'pdf-check', 'help-search'] as $page) {
            $this->get(route($page))->assertRedirect('/login');
        }
    }

    public function test_logged_in_users_can_open_the_pages()
    {
        $this->actingAs(User::factory()->create());

        foreach (['redaction', 'pdf-check', 'help-search'] as $page) {
            $this->get(route($page))->assertStatus(200);
        }
    }
}