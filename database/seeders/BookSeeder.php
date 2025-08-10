<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;
use Faker\Factory as Faker;
class BookSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $categoryIds = Category::pluck('id')->toArray();

        foreach (range(1, 20) as $i) {
            
            $coverUrl = "https://picsum.photos/300/400?random=" . rand(1, 1000);  
            Book::create([
                'category_id' => $categoryIds[array_rand($categoryIds)],
                'title' => $faker->sentence(rand(3, 5)),
                'author' => $faker->name,
                'year' => rand(2000, 2024),
                'stock' => rand(1, 10),
                'cover' => $coverUrl
            ]);
        }
    }
}
