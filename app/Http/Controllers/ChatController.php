<?php

namespace App\Http\Controllers;

use App\Services\ConsultantAgent;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __invoke(Request $request, ConsultantAgent $agent)
    {
        $data = $request->validate(['message' => 'required|string|max:2000']);

        $messages = $request->session()->get('chat', []);
        if (count($messages) > 40) {
            $messages = []; // per ilgas pokalbis: pradedame iš naujo
        }
        $messages[] = ['role' => 'user', 'content' => $data['message']];

        $messages = $agent->reply($messages);
        $request->session()->put('chat', $messages);

        $last = end($messages);
        $content = is_array($last['content']) ? $last['content'] : [['type' => 'text', 'text' => $last['content']]];
        $text = collect($content)->firstWhere('type', 'text');

        return ['reply' => $text['text'] ?? ''];
    }

    public function reset(Request $request)
    {
        $request->session()->forget('chat');

        return ['ok' => true];
    }
}
