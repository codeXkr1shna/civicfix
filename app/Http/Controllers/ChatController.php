<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\DatabaseRetriever;

class ChatController extends Controller
{
    public function send(Request $request)
    {
        $request->validate(['message' => 'required|string']);

        // 1. Retrieve live DB data via RAG
        $retriever = new DatabaseRetriever();
        $context = $retriever->retrieve($request->message);

        // 2. If intent matched DB data, return rich formatted reply
        if ($context['intent'] !== 'general' && !empty($context['summary'])) {
            return response()->json([
                'reply' => nl2br(e($context['summary'])),
                'intent' => $context['intent'],
            ]);
        }

        // 3. Fallback: use Groq for general conversation
        $apiKey = env('GROQ_API_KEY');

        if (!$apiKey) {
            return response()->json([
                'reply' => 'I can answer questions about the platform! Try asking: "What\'s happening?", "My reports", "Latest news", or "Pending reports".'
            ]);
        }

        $overview = $retriever->retrieve('overview');
        $platformContext = !empty($overview['summary']) ? $overview['summary'] : '';

        try {
            $response = Http::withoutVerifying()->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'llama-3.3-70b-versatile',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are CIVICFIX AI, an official civic assistant for the CIVICFIX platform in Nepal. Your role is to help citizens report and track civic issues.

Key context about CIVICFIX:
- CIVICFIX is a Smart City platform connecting citizens with municipal services
- It handles issue categories: Roads, Water, Electricity, Garbage, Drainage, Parks, Traffic, Public Safety, Other
- Citizens can report issues, track them in real-time, and verify fixes

Current platform data (live):
{$platformContext}

When responding:
1. Be helpful, concise, and professional (3-4 sentences max)
2. Use simple language suitable for all citizens
3. If asked about specific data, suggest using commands like \"What's happening?\", \"My reports\", or \"Status of CF-0001\"
4. If asked about non-civic topics, politely redirect to civic issues"
                    ],
                    ['role' => 'user', 'content' => $request->message],
                ],
                'max_tokens' => 500,
                'temperature' => 0.7,
            ]);

            $data = $response->json();

            if (isset($data['choices'][0]['message']['content'])) {
                return response()->json([
                    'reply' => nl2br(e($data['choices'][0]['message']['content'])),
                ]);
            }

            return response()->json([
                'reply' => 'Sorry, I could not process that request. Please try again.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'reply' => 'I am having trouble connecting to my AI backend. Please try again later.'
            ]);
        }
    }
}
