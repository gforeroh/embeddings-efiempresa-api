<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class HuggingFaceService
{
    protected string $apiToken;
    protected string $model;

    public function __construct()
    {
        $this->apiToken = env('HUGGINGFACE_API_TOKEN');
        // $this->model = 'sentence-transformers/all-MiniLM-L6-v2'; // puedes cambiarlo si quieres
        // $this->model = 'sentence-transformers/all-MiniLM-L6-v2'; // puedes cambiarlo si quieres
        // $this->model = 'sentence-transformers/paraphrase-MiniLM-L6-v2'; // puedes cambiarlo si quieres
        $this->model = 'BAAI/bge-small-en-v1.5'; // puedes cambiarlo si quieres
    }

    public function generateEmbedding(string $text): array
    {
        // $response = Http::withToken($this->apiToken)
        //     ->timeout(60)
        //     ->post("https://api-inference.huggingface.co/models/{$this->model}", [
        //         'inputs' => ['sentences' => $text, 'source_sentence' => $text],

        //     ]);

        // $response = Http::withToken($this->apiToken)
        //     ->timeout(60)
        //     ->post("https://api-inference.huggingface.co/pipeline/feature-extraction/{$this->model}", [
        //         'inputs' => $text,
        //     ]);

        // $url = "https://api-inference.huggingface.co/pipeline/feature-extraction/{$this->model}";

        // $response = Http::withToken($this->apiToken)
        //     ->timeout(60)
        //     ->post($url, ['inputs' => $text]);

        // $url = "https://api-inference.huggingface.co/pipeline/feature-extraction/{$this->model}";
        // $url = "https://api-inference.huggingface.co/pipeline/feature-extraction/{$this->model}";

        // $response = Http::withToken($this->apiToken)
        //     ->timeout(60)
        //     ->post($url, [
        //         'inputs' => $text,
        //     ]);

        $response = Http::post('http://localhost:8000/embed', ['text' => $text]);

        // if ($response->failed()) {
        //     throw new \Exception("Error al generar el embedding: " . $response->body());
        // }

        // dd($response->status(), $response->body());

        if ($response->failed()) {
            throw new \Exception("Error al generar el embedding: " . $response->body());
        }

        return $response->json()['embedding'];
    }
}
