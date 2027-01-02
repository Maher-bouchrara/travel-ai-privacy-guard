<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\User;
use App\Services\Redactor;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedactionTest extends TestCase
{
    use RefreshDatabase;

    // 1. The 20 practice messages: nothing personal is left
    public function test_practice_messages_have_no_leak()
    {
        $this->travelTo('2026-12-28');   // the rules use today's date, so we fix it

        $messages = json_decode(file_get_contents(base_path('tests/data/redaction/practice.json')), true);

        foreach ($messages as $message) {
            $redactor = new Redactor;
            $hidden = $redactor->hide($message['text'], $this->newConversation());

            // personal: must not be in the text anymore
            foreach ($message['hide'] as $value) {
                $this->assertStringNotContainsString($value, $hidden);
            }

            // not personal: still in the text, or we ask the user
            foreach ($message['keep'] as $value) {
                $this->assertTrue(str_contains($hidden, $value) || in_array($value, $redactor->unsure), $value);
            }
        }
    }
    
    // Some computers write "é" as "e" + "´": it must be hidden too
    public function test_special_accents_are_hidden()
    {
        $text = normalizer_normalize('Née le 12 août 1990', \Normalizer::FORM_D);   // write the accents in 2 parts

        $this->assertSame('Née le [BIRTHDATE_1]', (new Redactor)->hide($text, $this->newConversation()));
    }

    // 2. Same value = same placeholder, and the real values come back
    public function test_same_value_gets_the_same_placeholder()
    {
        $redactor = new Redactor;
        $conversation = $this->newConversation();
        $text = 'Write to ana@example.com or leo@example.com, not ana@example.com';

        $hidden = $redactor->hide($text, $conversation);

        $this->assertSame('Write to [EMAIL_1] or [EMAIL_2], not [EMAIL_1]', $hidden);
        $this->assertSame($text, $redactor->restore($hidden, $conversation));
    }

        // 3. Another user cannot read, write or delete my conversation
    public function test_other_users_get_a_404()
    {
        $conversation = $this->newConversation();
        $this->actingAs(User::factory()->create());   // log in as someone else

        $this->get(route('redaction.show', $conversation))->assertNotFound();
        $this->post(route('redaction.send', $conversation), ['text' => 'hello'])->assertNotFound();
        $this->delete(route('redaction.destroy', $conversation))->assertNotFound();
        $this->assertModelExists($conversation);
    }

    // 4. Not sure: nothing is sent until the user answers
    public function test_unsure_value_is_not_sent_before_the_answer()
    {
        $this->travelTo('2026-12-28');
        $conversation = $this->newConversation();
        $this->actingAs(User::find($conversation->user_id));   // log in as the owner
        $url = route('redaction.send', $conversation);

        // first click: there is a question, so 0 messages
        $this->post($url, ['text' => 'Ana 05/02/2026']);
        $this->assertSame(0, $conversation->messages()->count());

        // second click: the user answered (nothing ticked = hide)
        $this->post($url, ['text' => 'Ana 05/02/2026', 'answered' => true]);
        $this->assertSame('Ana [BIRTHDATE_1]', $conversation->messages()->first()->hidden_text);
    }

    // 5. Hiding fails: nothing is sent, and the user sees why
    public function test_nothing_is_sent_if_hiding_fails()
    {
        $conversation = $this->newConversation();

        // a fake Redactor that always crashes
        $this->mock(Redactor::class)->shouldReceive('hide')->andThrow(new Exception);

        $this->actingAs(User::find($conversation->user_id))
            ->post(route('redaction.send', $conversation), ['text' => 'hello'])
            ->assertSessionHasErrors('text');

        $this->assertSame(0, $conversation->messages()->count());
    }
    
    // 6. In the database, the real values are encrypted
    public function test_real_values_are_encrypted()
    {
        (new Redactor)->hide('Write to ana@example.com', $this->newConversation());

        $this->assertDatabaseCount('vault_items', 1);   // the value is saved...
        $this->assertDatabaseMissing('vault_items', ['value' => 'ana@example.com']);   // ...but we cannot read it
    }
    
    // a new user with an empty conversation
    private function newConversation(): Conversation
    {
        return Conversation::create(['user_id' => User::factory()->create()->id]);
    }
}