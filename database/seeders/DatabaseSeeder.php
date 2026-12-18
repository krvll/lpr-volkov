<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name'  => 'Волков Кирилл',
            'email' => 'volkov@example.com',
        ]);

        $categories = Category::factory()->count(4)->create();

        $tags = Tag::factory()->count(6)->create();

        Product::factory()
            ->count(16)
            ->recycle($categories)
            ->create()
            ->each(fn (Product $product) => $product->tags()->attach($tags->random(rand(0, 3))));
    }
}
