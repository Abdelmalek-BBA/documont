<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Spatie\Permission\Models\Permission;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\User;
class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Fetch the first user (or any user you want to associate)
        $user = User::first();
        $permission = Permission::firstOrCreate(['name' => 'create categories', ]);
        $user->givePermissionTo($permission);
      
        // Ensure a user exists
        if ($user) {
            Category::create([
                'name' => 'Business',
                'user_id' => $user->id, // Add the user_id here
            ]);

            Category::create([
                'name' => 'Technology',
                'user_id' => $user->id, // Add the user_id here
            ]);

            // Add more categories as needed
        } else {
            $this->command->error("No users found. Please create a user first.");
        }
    }
}
