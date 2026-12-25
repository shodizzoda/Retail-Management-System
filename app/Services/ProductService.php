<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductService
{
    
    /**
     * Получить отфильтрованный список товаров с учетом роли пользователя
     */
    public function getFilteredProducts(array $filters, User $user, int $perPage = 10): LengthAwarePaginator
    {
        $query = Product::with('category');

        // 1. Ограничение безопасности для продавца
        if ($user->role === 'seller') {
            $query->where('is_active', true);   
        }

        // 2. Фильтр по статусу (только для админа)
        if ($user->role === 'admin' && isset($filters['is_active']) && $filters['is_active'] !== '') {
            $query->where('is_active', (bool) $filters['is_active']);
        }

        // 3. Поиск по названию и штрихкоду (с оптимизацией индекса для barcode)
        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "{$search}%")
                    ->orWhere('barcode', 'like', "{$search}%");
            });
        }

        // 4. Фильтр по категории
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        return $query->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

}
