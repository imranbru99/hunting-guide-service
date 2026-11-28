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
            'q' => 'elk hunt montana bitterroot booking',
            'a' => 'Ridgecall books guided elk hunts after a consult on unit fit, dates, and fitness. Call (406) 555-0174 or use the contact form.',
        ],
        [
            'q' => 'mule deer glass stalk western montana',
            'a' => 'Mule deer packages emphasize glassing points and wind windows. We confirm access before opening day.',
        ],
        [
            'q' => 'upland bird day dog friendly',
            'a' => 'Upland bird days are shorter guided outings with dog-friendly routes when conditions allow.',
        ],
        [
            'q' => 'drop camp gear radio pickup',
            'a' => 'Drop camps include manifests, radio checks, and pickup windows tracked in our ERP.',
        ],
        [
            'q' => 'lodge nights meals shuttle',
            'a' => 'Lodge logistics cover bunks, meals, and shuttle timing so guides start on schedule.',
        ],
        [
            'q' => 'cost price deposit how much',
            'a' => 'Pricing depends on hunt length, lodge nights, and pack-out needs. Deposits lock dates after the consult.',
        ],
        [
            'q' => 'license tag regulations montana',
            'a' => 'Clients are responsible for valid licenses and tags. Ridgecall helps with unit orientation but does not sell licenses.',
        ],
        [
            'q' => 'missoula hamilton seeley service area',
            'a' => 'We operate around Missoula, the Bitterroot, Blackfoot, and western Montana units we know well.',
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
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Ridgecall Outfitters. We guide elk, mule deer, and upland trips across western Montana. Ask about seasons, gear, or booking — or call (406) 555-0174.';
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
                        'content' => 'You are the Ridgecall Outfitters assistant for a Missoula, MT hunting guide service. Be concise about guided hunts, lodge logistics, and gear. Never invent illegal hunting advice.',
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
                            ['text' => "You are the Ridgecall Outfitters assistant for a Missoula, MT hunting guide service. Be concise about guided hunts, lodge logistics, and gear. Never invent illegal hunting advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
