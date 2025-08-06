<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Document;
use App\Models\DocumentPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QueryTest extends TestCase
{
    use RefreshDatabase;

    protected function authenticate()
    {
        $user = User::factory()->create();
        $token = auth()->login($user);

        return ['Authorization' => "Bearer $token"];
    }

    /** @test */
    public function user_can_query_and_get_similar_pages()
    {
        $headers = $this->authenticate();

        $document = Document::factory()->create([
            'name' => 'DocTest',
            'path' => 'documents/test.pdf'
        ]);

        DocumentPage::factory()->create([
            'document_id' => $document->id,
            'page_number' => 1,
            'content' => 'El medio ambiente está en peligro debido a la contaminación.',
            'embedding' => array_fill(0, 1536, 0.5),
        ]);

        // Mock de embedding esperado (esto requiere sobrescribir el método generateEmbedding si se quiere hacer test sin API externa)
        $this->mockMethodForEmbedding([0.5] * 1536);

        $response = $this->postJson('/api/query', [
            'question' => '¿Qué causa el daño ambiental?'
        ], $headers);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'content' => 'El medio ambiente está en peligro debido a la contaminación.'
        ]);
    }

    /** @test */
    public function query_requires_authentication()
    {
        $response = $this->postJson('/api/query', [
            'question' => '¿Dónde está el contenido relevante?'
        ]);

        $response->assertStatus(401);
    }

    protected function mockMethodForEmbedding(array $vector)
    {
        // Este método es opcional para evitar hacer llamadas reales al API
        $this->mock(\App\Http\Controllers\QueryController::class, function ($mock) use ($vector) {
            $mock->shouldReceive('generateEmbedding')
                ->andReturn($vector);
        });
    }
}
