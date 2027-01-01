<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\HelpSearch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HelpSearchTest extends TestCase
{
    use RefreshDatabase;

    // 1. Small words like "can" do not change the winner
    public function test_small_words_do_not_win()
    {
        $articles = (new HelpSearch)->search('How can I cancel my trip');

        $this->assertSame('Cancel a trip and get a refund', $articles[0]['title']);
    }

    // 2. The button "Run the 30 questions" (Simple): 8 wrong, so 22 right
    public function test_simple_finds_22_of_30()
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('help-search.run'))
            ->assertInertia(fn ($page) => $page->where('total', 30)->has('wrong', 8));
    }
}