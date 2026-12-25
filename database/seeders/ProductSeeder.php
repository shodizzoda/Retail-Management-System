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
                'stock_quantity' => 45.000,
                'min_stock_quantity' => 10.000,
                'sale_price' => 12.00,
                'unit' => 'pcs',
                'is_active' => true,
                'barcode' => '4601234567890',
            ],
            [
                'category_id' => $categories['Напитки'],
                'name' => 'Вода минеральная без газа 1л',
                'stock_quantity' => 80.000,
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
                'stock_quantity' => 24.000,
                'min_stock_quantity' => 10.000,
                'sale_price' => 11.50,
                'unit' => 'pcs',
                'is_active' => true,
                'barcode' => '4601234567892',
            ],
            [
                'category_id' => $categories['Молочная продукция'],
                'name' => 'Сметана 20% развесная',
                'stock_quantity' => 3.500, // Малый остаток для теста уведомлений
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
                'stock_quantity' => 30.000,
                'min_stock_quantity' => 5.000,
                'sale_price' => 4.00,
                'unit' => 'pcs',
                'is_active' => true,
                'barcode' => null, // Без штрихкода
            ],
            [
                'category_id' => $categories['Хлеб и выпечка'],
                'name' => 'Батон нарезной',
                'stock_quantity' => 15.000,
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
                'stock_quantity' => 42.500,
                'min_stock_quantity' => 15.000,
                'sale_price' => 24.00,
                'unit' => 'kg',
                'is_active' => true,
                'barcode' => '2000000000022',
            ],
            [
                'category_id' => $categories['Бакалея и крупы'],
                'name' => 'Масло подсолнечное на разлив',
                'stock_quantity' => 18.000,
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
                'stock_quantity' => 4.000, // Малый остаток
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
                'stock_quantity' => 25.450,
                'min_stock_quantity' => 8.000,
                'sale_price' => 13.50,
                'unit' => 'kg',
                'is_active' => true,
                'barcode' => '2000000000046',
            ],
            [
                'category_id' => $categories['Овощи и фрукты'],
                'name' => 'Картофель',
                'stock_quantity' => 65.000,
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
                'stock_quantity' => 12.000,
                'min_stock_quantity' => 5.000,
                'sale_price' => 16.00,
                'unit' => 'pcs',
                'is_active' => true,
                'barcode' => '4601234567895',
            ],
            [
                'category_id' => $categories['Бытовая химия'],
                'name' => 'Стиральный порошок (старый привоз)',
                'stock_quantity' => 0.000,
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
