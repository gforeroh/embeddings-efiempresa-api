<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Tymon\JWTAuth\Facades\JWTAuth;

class DocumentUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function authenticate()
    {
        $user = User::factory()->create();
        $token = JWTAuth::fromUser($user);

        return ['Authorization' => "Bearer $token"];
    }

    /** @test */
    public function user_can_upload_pdf_and_process_pages()
    {
        Storage::fake('local');

        $headers = $this->authenticate();

        $file = UploadedFile::fake()->create('test.pdf', 100, 'application/pdf');

        $response = $this->postJson('/api/documents/upload', [
            'file' => $file,
        ], $headers);

        $response->assertStatus(200);
        $response->assertJsonStructure(['message']);

        $this->assertDatabaseHas('documents', [
            'name' => 'test.pdf',
        ]);
    }

    /** @test */
    public function upload_requires_authentication()
    {
        $file = UploadedFile::fake()->create('unauth.pdf', 50, 'application/pdf');

        $response = $this->postJson('/api/documents/upload', [
            'file' => $file,
        ]);

        $response->assertStatus(401);
    }
}
