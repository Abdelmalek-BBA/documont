<?php

namespace Tests\Unit;

use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class UserTest extends TestCase
{
    // This test creates permissions for users using firstOrCreate
    public function it_can_create_permissions_for_users()
    {
        // Use firstOrCreate to avoid duplication errors
        Permission::firstOrCreate(
            ['name' => 'create documents'],  // Look for this permission
            ['guard_name' => 'web']          // Guard to use if not found
        );

        // Continue with your test logic here
        $this->assertTrue(true); // Replace with your actual test logic
    }

    // Setup function to seed roles and permissions before each test
    protected function setUp(): void
    {
        parent::setUp();

        // Run seeders before each test
        $this->artisan('db:seed', ['--class' => 'RoleAndPermissionSeeder']);
    }

    // Example test to demonstrate testing functionality
    public function test_example()
    {
        $this->assertTrue(true); // Example test logic
    }

    // Add more tests as needed
}
