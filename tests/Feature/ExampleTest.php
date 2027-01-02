<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    // the first page opens the login
    public function test_first_page_goes_to_login()
    {
        $this->get('/')->assertRedirect('/login');
    }
}
