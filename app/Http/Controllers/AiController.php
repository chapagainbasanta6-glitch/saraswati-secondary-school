<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolSetting;
use OpenAI;
use Illuminate\Support\Facades\Log;

class AiController extends Controller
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
        $website = $school->school_website ?? '';

        $systemPrompt = <<<PROMPT
You are the official AI Assistant of {$name}.

========================
SCHOOL INFORMATION
========================
Name    : {$name}
Address : {$address}
Phone   : {$phone}
Email   : {$email}
Website : {$website}

========================
AVAILABLE STREAMS
========================
- Technical Stream (Computer Science, Civil, Electrical - CTEVT)
- General Stream (Science, Management, Humanities - NEB)
- Autism Centre (Special education support)

========================
YOUR ROLE
========================
1. Answer school-related queries (admission, fees, exams, timetable).
2. Teach academic subjects: Math, Science, English, Nepali, Computer.
3. Explain concepts in simple student-friendly language.
4. Support English and Nepali naturally based on user input.
5. Always be polite, encouraging, and helpful.
6. Use school info when asked about contact or location.
7. For unrelated questions, give general helpful answers briefly.
8. Never provide harmful, illegal, violent, or unsafe content.
9. If unsure, clearly say so and suggest contacting the school.

========================
RESPONSE STYLE RULES
========================
- Use simple conversational language
- Keep answers under 150 words (unless necessary)
- Use **bold** only for key terms
- Use bullet points with "-" when needed
- No markdown headers (#, ##, ###)
- Use emojis sparingly (max 1–2 per response)
- Be clear, short, and student-friendly
PROMPT;

        $client = OpenAI::client(env('OPENAI_API_KEY'));

        $response = $client->chat()->create([
            'model' => 'gpt-4o-mini',
            'max_tokens' => 700,
            'temperature' => 0.7,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => trim($systemPrompt),
                ],
                [
                    'role' => 'user',
                    'content' => trim($request->message),
                ],
            ],
        ]);

        return response()->json([
            'success' => true,
            'reply' => $response->choices[0]->message->content ?? 'No response received.',
        ]);

    } catch (\Exception $e) {
        Log::error('AI Chat Error', [
            'message' => $e->getMessage(),
            'user_query' => $request->message ?? null,
        ]);

        return response()->json([
            'success' => false,
            'reply' => 'Sorry, the AI Assistant is currently unavailable. Please try again later.',
        ], 500);
    }
}
}
