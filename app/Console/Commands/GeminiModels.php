<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class GeminiModels extends Command
{
    protected $signature   = 'gemini:models';
    protected $description = 'List all Gemini models available for your API key';

    public function handle(): int
    {
        $apiKey = config('services.gemini.key');

        if (!$apiKey) {
            $this->error('GEMINI_API_KEY not set in .env');
            return self::FAILURE;
        }

        $response = Http::withHeaders([
                'Content-Type'   => 'application/json',
                'x-goog-api-key' => $apiKey,
            ])
            ->withoutVerifying()
            ->timeout(15)
            ->get('https://generativelanguage.googleapis.com/v1beta/models');

        if ($response->failed()) {
            $this->error('API error: ' . ($response->json('error.message') ?? $response->body()));
            return self::FAILURE;
        }

        $models = collect($response->json('models', []))
            ->sortBy('name');

        $this->info("\nAvailable models for your key:\n");

        foreach ($models as $m) {
            $methods = implode(', ', $m['supportedGenerationMethods'] ?? []);
            $this->line("  <info>{$m['name']}</info>  —  {$methods}");
        }

        $this->newLine();
        return self::SUCCESS;
    }
}
