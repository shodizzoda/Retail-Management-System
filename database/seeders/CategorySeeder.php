<?php

namespace Database\Seeders;


use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Напитки', 'is_active' => true],
            ['name' => 'Молочная продукция', 'is_active' => true],
            ['name' => 'Хлеб и выпечка', 'is_active' => true],
            ['name' => 'Бакалея и крупы', 'is_active' => true],
            ['name' => 'Кондитерские изделия', 'is_active' => true],
            ['name' => 'Овощи и фрукты', 'is_active' => true],
            ['name' => 'Бытовая химия', 'is_active' => true],
        ];

        foreach ($categories as $category) {
            Category::query()->firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
