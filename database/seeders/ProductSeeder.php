<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Category;
use App\Models\Product;
class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();


        $categories->each(function ($category) {
            Product::factory(5)->create([
                'category_id' => $category->id,
                'user_id' => $category->user_id
            ]);
        });
    }
}
