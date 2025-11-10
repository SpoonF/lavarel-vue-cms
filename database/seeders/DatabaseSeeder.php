<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Category::factory(30)->create();
        $products = Product::factory(400)->create();
        $tags = Tag::factory(50)->create();

        foreach ($products as $product) {
            $tagsId = $tags->random(random_int(5,10))->pluck('id');
            $product->tags()->attach($tagsId);
        }
        // User::factory(10)->create();

//        User::factory()->create([
//            'name' => 'Test User',
//            'email' => 'test@example.com',
//        ]);
    }
}
