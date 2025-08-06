<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class HuggingFaceService
{
    protected string $apiToken;
    protected string $model;
    protected string $url;

    public function __construct()
    {
        $this->apiToken = config('services.huggingface.key');
        $this->model = 'sentence-transformers/all-MiniLM-L6-v2';
        $this->url = "https://router.huggingface.co/hf-inference/models/{$this->model}/pipeline/feature-extraction";
    }

    public function generateEmbedding(string $text): array
    {

        $response = Http::withToken($this->apiToken)
            ->timeout(15)
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->post($this->url, [
                'inputs' => $text,
            ]);

        // dd($response->status(), $response->body());

        if ($response->failed()) {
            throw new \Exception("Error al generar el embedding: " . $response->body());
        }

        return $response->json();
    }
}
