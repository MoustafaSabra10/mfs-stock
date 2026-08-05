<?php

namespace App\Http\Controllers;

use App\Models\RagChunk;
use App\Models\Setting;
use App\Services\RagService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    private int $topK = 5;

    public function __construct(private RagService $rag) {}

    public function index()
    {
        return view('chat.index');
    }

    public function ask(Request $request)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        $apiKey = config('services.gemini.key');
        if (!$apiKey) {
            return response()->json(['reply' => '⚠️ No GEMINI_API_KEY configured.']);
        }

        // ── 1. Embed the question ─────────────────────────────────────────────
        $questionVec = $this->rag->embed($request->message);

        // ── 2. Retrieve top-K chunks ──────────────────────────────────────────
        $chunks = RagChunk::all();

        if ($chunks->isEmpty()) {
            return response()->json([
                'reply' => '⚠️ Knowledge base is empty. Run `php artisan rag:index` first.',
            ]);
        }

        if ($questionVec) {
            // True vector search — cosine similarity
            $chunksWithVec = $chunks->whereNotNull('embedding');
            $ranked = $chunksWithVec
                ->map(fn($c) => [
                    'content' => $c->content,
                    'score'   => $this->cosineSimilarity($questionVec, $c->embedding_array),
                ])
                ->sortByDesc('score')
                ->take($this->topK)
                ->pluck('content');
        } else {
            // Fallback: keyword search (if embedding fails)
            $ranked = $this->retrieveByKeyword($request->message, $chunks);
            $ranked = collect($ranked);
        }

        // ── 3. Build prompt ───────────────────────────────────────────────────
        $shopName = Setting::get('shop_name', 'MFS');
        $today    = now()->format('d M Y');
        $context  = $ranked->join("\n\n");

        $systemPrompt = <<<PROMPT
You are a smart business assistant for "{$shopName}", a kids wholesale clothing business.
Today is {$today}.
Answer the user's question using ONLY the business data provided below.
Be direct, use specific numbers, and keep your answer concise.
If the data doesn't contain enough information, say so honestly.

=== RETRIEVED BUSINESS DATA ===

{$context}
PROMPT;

        // ── 4. Generate answer (with retry on 503) ───────────────────────────
        $genModel = config('services.gemini.model');
        $url      = "https://generativelanguage.googleapis.com/v1beta/models/{$genModel}:generateContent";

        $payload = [
            'system_instruction' => [
                'parts' => [['text' => $systemPrompt]],
            ],
            'contents' => [
                ['role' => 'user', 'parts' => [['text' => $request->message]]],
            ],
            'generationConfig' => [
                'maxOutputTokens' => 1024,
                'temperature'     => 0.4,
            ],
        ];

        $maxAttempts = 3;
        $response    = null;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                $response = Http::withHeaders([
                        'Content-Type'   => 'application/json',
                        'x-goog-api-key' => $apiKey,
                    ])
                    ->withoutVerifying()
                    ->timeout(60)
                    ->post($url, $payload);
            } catch (\Exception $e) {
                return response()->json(['reply' => '❌ Connection error: ' . $e->getMessage()]);
            }

            // Success or a permanent error — stop retrying
            if ($response->successful() || $response->status() !== 503) {
                break;
            }

            // 503 — wait and retry (2 s, then 4 s)
            if ($attempt < $maxAttempts) {
                sleep($attempt * 2);
            }
        }

        if ($response->failed()) {
            $status = $response->status();
            if ($status === 503) {
                return response()->json([
                    'reply' => '⏳ The AI assistant is temporarily busy. Please wait a few seconds and try again.',
                ]);
            }
            $error = $response->json('error.message') ?? $response->body();
            return response()->json(['reply' => "❌ Gemini error ({$status}): {$error}"]);
        }

        // Newer Gemini models (2.5+) put a "thought" part first — skip it
        $parts = $response->json('candidates.0.content.parts') ?? [];
        $reply = '';
        foreach ($parts as $part) {
            if (!($part['thought'] ?? false) && isset($part['text'])) {
                $reply = $part['text'];
                break;
            }
        }
        if (!$reply) $reply = 'No response received.';

        return response()->json(['reply' => $reply]);
    }

    // ── Cosine similarity ─────────────────────────────────────────────────────
    private function cosineSimilarity(array $a, array $b): float
    {
        $dot = $normA = $normB = 0.0;
        $len = min(count($a), count($b));
        for ($i = 0; $i < $len; $i++) {
            $dot   += $a[$i] * $b[$i];
            $normA += $a[$i] * $a[$i];
            $normB += $b[$i] * $b[$i];
        }
        return ($normA > 0 && $normB > 0) ? $dot / (sqrt($normA) * sqrt($normB)) : 0.0;
    }

    // ── Keyword fallback (TF-IDF) ─────────────────────────────────────────────
    private function retrieveByKeyword(string $query, $chunks): array
    {
        $terms = $this->tokenize($query);

        if (empty($terms)) {
            return $chunks->take($this->topK)->pluck('content')->toArray();
        }

        $scored = $chunks->map(function ($chunk) use ($terms) {
            $content = mb_strtolower($chunk->content);
            $score   = 0.0;
            foreach ($terms as $t) {
                $n = substr_count($content, $t);
                if ($n > 0) $score += 1.0 + log($n + 1);
            }
            if (in_array($chunk->chunk_type, ['summary', 'client'])) $score *= 1.2;
            return ['content' => $chunk->content, 'score' => $score];
        });

        $top = $scored->sortByDesc('score')->take($this->topK);
        if ($top->max('score') == 0.0) {
            return $chunks->where('chunk_type', 'summary')->take($this->topK)->pluck('content')->toArray();
        }
        return $top->pluck('content')->toArray();
    }

    private function tokenize(string $text): array
    {
        $text  = mb_strtolower($text);
        $text  = preg_replace('/[^a-z0-9\s]/u', ' ', $text);
        $words = preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        $stop  = ['the','a','an','is','are','was','were','have','has','do','does','will',
                  'would','could','should','to','of','in','on','at','by','for','with',
                  'from','and','or','but','that','this','what','how','my','your','it',
                  'i','we','they','me','us','tell','show','give','list','get','find'];
        return array_values(array_filter($words, fn($w) => !in_array($w, $stop) && mb_strlen($w) > 2));
    }
}
