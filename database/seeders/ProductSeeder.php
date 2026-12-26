<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Получаем ID категорий по их названиям (ключ => название, значение => id)
        $categories = Category::pluck('id', 'name');

        $products = [
            // Напитки
            [
                'category_id' => $categories['Напитки'],
                'name' => 'Coca-Cola 1.5л',
                'min_stock_quantity' => 10.000,
                'sale_price' => 12.00,
                'unit' => 'pcs',
                'is_active' => true,
                'barcode' => '4601234567890',
            ],
            [
                'category_id' => $categories['Напитки'],
                'name' => 'Вода минеральная без газа 1л',
                'min_stock_quantity' => 20.000,
                'sale_price' => 4.50,
                'unit' => 'pcs',
                'is_active' => true,
                'barcode' => '4601234567891',
            ],

            // Молочная продукция
            [
                'category_id' => $categories['Молочная продукция'],
                'name' => 'Молоко 3.2% (1л)',
                'min_stock_quantity' => 10.000,
                'sale_price' => 11.50,
                'unit' => 'pcs',
                'is_active' => true,
                'barcode' => '4601234567892',
            ],
            [
                'category_id' => $categories['Молочная продукция'],
                'name' => 'Сметана 20% развесная',
                'min_stock_quantity' => 5.000,
                'sale_price' => 28.00,
                'unit' => 'kg',
                'is_active' => true,
                'barcode' => '2000000000015',
            ],

            // Хлеб и выпечка
            [
                'category_id' => $categories['Хлеб и выпечка'],
                'name' => 'Лепешка тандырная',
                'min_stock_quantity' => 5.000,
                'sale_price' => 4.00,
                'unit' => 'pcs',
                'is_active' => true,
                'barcode' => null, // Без штрихкода
            ],
            [
                'category_id' => $categories['Хлеб и выпечка'],
                'name' => 'Батон нарезной',
                'min_stock_quantity' => 5.000,
                'sale_price' => 5.50,
                'unit' => 'pcs',
                'is_active' => true,
                'barcode' => '4601234567893',
            ],

            // Бакалея и крупы
            [
                'category_id' => $categories['Бакалея и крупы'],
                'name' => 'Рис Девзира развесной',
                'min_stock_quantity' => 15.000,
                'sale_price' => 24.00,
                'unit' => 'kg',
                'is_active' => true,
                'barcode' => '2000000000022',
            ],
            [
                'category_id' => $categories['Бакалея и крупы'],
                'name' => 'Масло подсолнечное на разлив',
                'min_stock_quantity' => 10.000,
                'sale_price' => 19.00,
                'unit' => 'l',
                'is_active' => true,
                'barcode' => '2000000000039',
            ],

            // Кондитерские изделия
            [
                'category_id' => $categories['Кондитерские изделия'],
                'name' => 'Шоколад молочный 90г',
                'min_stock_quantity' => 10.000,
                'sale_price' => 14.00,
                'unit' => 'pcs',
                'is_active' => true,
                'barcode' => '4601234567894',
            ],

            // Овощи и фрукты
            [
                'category_id' => $categories['Овощи и фрукты'],
                'name' => 'Яблоки Голден',
                'min_stock_quantity' => 8.000,
                'sale_price' => 13.50,
                'unit' => 'kg',
                'is_active' => true,
                'barcode' => '2000000000046',
            ],
            [
                'category_id' => $categories['Овощи и фрукты'],
                'name' => 'Картофель',
                'min_stock_quantity' => 20.000,
                'sale_price' => 5.00,
                'unit' => 'kg',
                'is_active' => true,
                'barcode' => '2000000000053',
            ],

            // Бытовая химия
            [
                'category_id' => $categories['Бытовая химия'],
                'name' => 'Средство для мытья посуды 500мл',
                'min_stock_quantity' => 5.000,
                'sale_price' => 16.00,
                'unit' => 'pcs',
                'is_active' => true,
                'barcode' => '4601234567895',
            ],
            [
                'category_id' => $categories['Бытовая химия'],
                'name' => 'Стиральный порошок (старый привоз)',
                'min_stock_quantity' => 3.000,
                'sale_price' => 45.00,
                'unit' => 'pcs',
                'is_active' => false, // Неактивный товар для теста фильтра
                'barcode' => '4601234567896',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']], 
                $product
            );
        }
    }
}
