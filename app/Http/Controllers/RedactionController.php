<?php

namespace App\Http\Controllers;

use App\Models\Conversation;   // the conversations table
use Illuminate\Http\Request;   // the browser's request
use Inertia\Inertia;           // opens Vue pages from PHP
use App\Services\FakeModel;    // the fake AI
use App\Services\Redactor;     // hide() and restore()
use Throwable;                 // any kind of error

// Handles everything under /redaction
class RedactionController extends Controller
{
    // GET /redaction : show the page with my conversations
    public function index(Request $request)
    {
        return Inertia::render('redaction/Index', [
            // only the conversations of the logged-in user
            'conversations' => Conversation::where('user_id', $request->user()->id)->get(),
        ]);
    }

    // POST /redaction : create an empty conversation, then open it
    public function store(Request $request)
    {
        // the owner is always the logged-in user
        $conversation = Conversation::create(['user_id' => $request->user()->id]);

        // send the browser to /redaction/{id}
        return to_route('redaction.show', $conversation);
    }

    // GET /redaction/{conversation} : open one conversation
    public function show(Request $request, Conversation $conversation, Redactor $redactor)
    {
        // SECURITY: not the owner? stop here with "404 not found"
        abort_if($conversation->user_id !== $request->user()->id, 404);

        // prepare the messages for the page
        $messages = [];
        foreach ($conversation->messages as $message) {
            $messages[] = [
                'id' => $message->id,
                'text' => $redactor->restore($message->hidden_text, $conversation),   // what I wrote
                'hidden_text' => $message->hidden_text,   // what the model received
                'final_answer' => $redactor->restore($message->hidden_answer, $conversation),
            ];
        }

        return Inertia::render('redaction/Index', [
            'conversations' => Conversation::where('user_id', $request->user()->id)->get(),
            'conversationId' => $conversation->id,   // the one that is open
            'messages' => $messages,
            'unsure' => $redactor->unsure,   // the values to ask about (often empty)
        ]);
    }

    // DELETE /redaction/{conversation} : delete a conversation
    public function destroy(Request $request, Conversation $conversation)
    {
        // SECURITY: only the owner can delete it
        abort_if($conversation->user_id !== $request->user()->id, 404);

        // the database also deletes its messages and its hidden values (cascadeOnDelete)
        $conversation->delete();

        return to_route('redaction');
    }

    // POST /redaction/{conversation} : send a message
    public function send(Request $request, Conversation $conversation, Redactor $redactor, FakeModel $model)
    {
        // SECURITY: only the owner can write here
        abort_if($conversation->user_id !== $request->user()->id, 404);
        
        // the values the user wants to keep (often empty)
        $redactor->keep = $request->input('keep', []);

        // 1. HIDE. If anything goes wrong, nothing is sent or saved
        try {
            $hiddenText = $redactor->hide($request->input('text'), $conversation);
        } catch (Throwable $error) {
            return back()->withErrors(['text' => 'Message not sent: the personal data could not be hidden.']);
        }

        // NOT SURE? Stop here and show the questions: nothing is sent or saved as a message
        // answered = true when the user has clicked Hide or Keep for each value
        if ($redactor->unsure && ! $request->boolean('answered')) {
            return $this->show($request, $conversation, $redactor);
        }

        // 2. ASK THE MODEL, and join its pieces ("[EMA" + "IL_1]")
        $hiddenAnswer = '';
        foreach ($model->answer($hiddenText) as $piece) {
            $hiddenAnswer .= $piece;
        }

        // 3. SAVE only the hidden versions
        $conversation->messages()->create([
            'hidden_text' => $hiddenText,
            'hidden_answer' => $hiddenAnswer,
        ]);

        // 4. go back to the conversation page
        // to_route(nickname, value) = redirect the browser
        //   nickname : the ->name('...') of the route in web.php
        //   value    : fills {conversation} in the URL  ->  /redaction/1
        return to_route('redaction.show', $conversation);
    }
}