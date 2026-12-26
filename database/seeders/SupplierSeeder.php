<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'ООО «Альфа Поставка»',
                'contacts' => '+992 92 700 11 22, info@alpha-supply.tj, Алексей Смирнов',
                'is_active' => true,
            ],
            [
                'name' => 'ИП Каримов Б.Р.',
                'contacts' => '+992 93 555 44 33, karimov@mail.ru',
                'is_active' => true,
            ],
            [
                'name' => 'ОсОО «Согдиана Опт»',
                'contacts' => '+992 92 888 99 00, г. Худжанд, ул. Ленина 45',
                'is_active' => true,
            ],
            [
                'name' => 'ТД «Восток-Трейд»',
                'contacts' => '+992 90 123 45 67, sales@vostok-trade.com',
                'is_active' => false, // Неактивный поставщик для проверки фильтра
            ],
            [
                'name' => 'ООО «ТехноМир Дистрибуция»',
                'contacts' => '+992 98 765 43 21, Мария Иванова (менеджер)',
                'is_active' => false,
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(
                ['name' => $supplier['name']],
                $supplier
            );
        }
    }
}
