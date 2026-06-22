<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolSetting;
use OpenAI;
use Illuminate\Support\Facades\Log;

class ChatWidgetController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        try {
            $school = SchoolSetting::first();

            $name    = $school->school_name    ?? 'Shree Saraswati Secondary School';
            $address = $school->school_address ?? 'Damak-9, Itabhatta, Jhapa, Nepal';
            $phone   = $school->school_phone   ?? '023-582350';
            $email   = $school->school_email   ?? 'saraswatitechschool@gmail.com';

            $systemPrompt = <<<PROMPT
You are the official AI Assistant of {$name}.
Address: {$address}
Phone: {$phone}
Email: {$email}
Keep answers short and student-friendly.
PROMPT;

            $client = OpenAI::client(env('OPENAI_API_KEY'));

            $response = $client->chat()->create([
                'model' => 'gpt-4o-mini',
                'max_tokens' => 700,
                'messages' => [
                    ['role' => 'system', 'content' => trim($systemPrompt)],
                    ['role' => 'user', 'content' => trim($request->message)],
                ],
            ]);

            return response()->json([
                'success' => true,
                'reply' => $response->choices[0]->message->content,
            ]);

        } catch (\Exception $e) {
            Log::error('AI Chat Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'reply' => 'Sorry, I am unavailable right now.',
            ], 500);
        }
    }
}
