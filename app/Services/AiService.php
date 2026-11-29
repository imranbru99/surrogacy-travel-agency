<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'surrogacy travel agency phoenix match clinic birth week',
            'a' => 'Kinova runs intake briefs, match-coordination desks, clinic itinerary stacks, legal packet routing, birth-week lodging logistics, and journey-week support for Phoenix intended parents.',
        ],
        [
            'q' => 'intake brief goals dates companions',
            'a' => 'Kinova stores clinic windows and the first travel hold with the brief.',
        ],
        [
            'q' => 'match coordination intro note packs',
            'a' => 'Match jobs publish intro windows and note packs.',
        ],
        [
            'q' => 'clinic itinerary appointment schedule backup',
            'a' => 'Clinic jobs store appointment notes and schedule backups.',
        ],
        [
            'q' => 'phoenix scottsdale tempe mesa service area',
            'a' => 'We serve Phoenix, Valley of the Sun, and U.S. surrogacy travel corridors.',
        ],
        [
            'q' => 'cost price surrogacy travel estimate',
            'a' => 'Fees depend on days and journey depth. Kinova quotes after the intake.',
        ],
        [
            'q' => 'whatsapp surrogacy status',
            'a' => 'Message Kinova on WhatsApp or call (602) 555-3702 for journey status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a surrogacy travel agency about: {$prompt}",
            'description' => "Write a compelling service description for a surrogacy travel agency: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a surrogacy travel agency ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this surrogacy travel agency operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Kinova Surrogacy Circuits. We run Phoenix surrogacy journeys and clinic matches. Ask about planning - or call (602) 555-3702.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Kinova Surrogacy Circuits assistant for a Phoenix, AZ surrogacy travel agency. Be concise about intakes, matches, and lodging. Never invent legal outcomes, medical guarantees, or agency placement promises.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Kinova Surrogacy Circuits assistant for a Phoenix, AZ surrogacy travel agency. Be concise about intakes, matches, and lodging. Never invent legal outcomes, medical guarantees, or agency placement promises.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
