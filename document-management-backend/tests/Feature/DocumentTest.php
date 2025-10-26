<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Document;
// use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
class DocumentTest extends TestCase
{
    // use RefreshDatabase;

    /** @test */

    
    public function it_allows_authenticated_user_to_create_a_document()
    {
        $user = User::factory()->create(); // Create a user for the test
        Storage::fake('public'); // Fake the public storage
    
        $file = UploadedFile::fake()->create('document.pdf', 100); // Create a fake file
    
        $response = $this->actingAs($user)->postJson('/api/documents', [
            'title' => 'Test Document',
            'file' => $file,
            'category_id' => 1,
        ]);
    
        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'id', 'title', 'file_path', 'category_id', 'user_id',
                 ]);
    }
    
    
    

    /** @test */
    public function it_prevents_unauthenticated_user_from_creating_a_document()
    {
        $response = $this->postJson('/api/documents', [
            'title' => 'My First Document',
            'file_path' => 'documents/file.pdf',
            'category_id' => 1,
        ]);

        $response->assertStatus(401); // Unauthorized
    }
}
