<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
// use Illuminate\Foundation\Testing\RefreshDatabase;

class CategoryTest extends TestCase
{
    // use RefreshDatabase;


    public function it_fetches_all_categories()
    {
        $user = User::factory()->create(); // Create a user
        $this->actingAs($user); // Authenticate the user
        $response = $this->getJson('/api/categories');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     '*' => ['id', 'name'],
                 ]);
    }


    public function it_allows_admin_to_create_category()
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin, 'sanctum');

        $response = $this->postJson('/api/categories', [
            'name' => 'New Category',
        ]);

        $response->assertStatus(201)
                 ->assertJson([
                     'name' => 'New Category',
                 ]);
    }
}
