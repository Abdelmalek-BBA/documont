<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Document; // Make sure this line is included
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Document::create([
            'title' => 'Business Plan',
            'file_path' => 'documents/business_plan.pdf',
            'category_id' => Category::where('name', 'Business')->first()->id,
            'user_id' => User::first()->id, // Assuming the first user is the owner
        ]);
    }
}
