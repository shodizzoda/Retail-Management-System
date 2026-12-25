<x-app-layout>

    @php
        $isAdmin = auth()->user()->role === 'admin';
    @endphp

    <div class="min-h-screen bg-[#0B0F14] px-4 py-8 text-slate-100 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-7xl space-y-7">

            <!-- Page heading -->
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-400">
                        Product catalog
                    </p>

                    <h1 class="mt-2 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Товары
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Каталог товаров и текущие складские остатки.
                    </p>
                </div>

                @if ($isAdmin)
                    <a href="{{ route('products.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/10 transition hover:bg-emerald-400">

                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                        </svg>

                        Добавить товар
                    </a>
                @endif

            </div>

            <!-- Success message -->
            @if (session('success'))
                <div
                    class="flex items-center gap-3 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-5 py-4 text-sm text-emerald-400">

                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                    </svg>

                    {{ session('success') }}

                </div>
            @endif

            <!-- Filters -->
            <div class="rounded-2xl border border-[#263244] bg-[#151C26] p-5 sm:p-6">

                <div class="mb-5">
                    <h2 class="text-base font-semibold text-white">
                        Поиск и фильтрация
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Найдите товар по названию, штрихкоду или категории.
                    </p>
                </div>

                <form action="{{ route('products.index') }}" method="GET">

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

                        <!-- Search -->
                        <div>
                            <label for="search" class="mb-2 block text-sm font-medium text-slate-300">
                                Поиск
                            </label>

                            <input type="text" id="search" name="search" value="{{ request('search') }}"
                                placeholder="Название или штрихкод"
                                class="w-full rounded-xl border border-[#334155] bg-[#0F1722] px-4 py-3 text-sm text-slate-100 placeholder-slate-600 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10">
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category_id" class="mb-2 block text-sm font-medium text-slate-300">
                                Категория
                            </label>

                            <select id="category_id" name="category_id"
                                class="w-full rounded-xl border border-[#334155] bg-[#0F1722] px-4 py-3 text-sm text-slate-100 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10">

                                <option value="">Все категории</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>

                                        {{ $category->name }}
                                        {{ !$category->is_active ? '(неактивна)' : '' }}

                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Status: Admin only -->
                        @if ($isAdmin)
                            <div>
                                <label for="is_active" class="mb-2 block text-sm font-medium text-slate-300">
                                    Статус
                                </label>

                                <select id="is_active" name="is_active"
                                    class="w-full rounded-xl border border-[#334155] bg-[#0F1722] px-4 py-3 text-sm text-slate-100 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10">

                                    <option value="">Все статусы</option>

                                    <option value="1" @selected(request('is_active') === '1')>
                                        Активные
                                    </option>

                                    <option value="0" @selected(request('is_active') === '0')>
                                        Неактивные
                                    </option>

                                </select>
                            </div>
                        @endif

                        <!-- Buttons -->
                        <div class="flex items-end gap-3">

                            <button type="submit"
                                class="flex-1 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-400">
                                Применить
                            </button>

                            <a href="{{ route('products.index') }}"
                                class="rounded-xl border border-[#334155] px-5 py-3 text-sm font-medium text-slate-300 transition hover:bg-[#202C3B] hover:text-white">
                                Сбросить
                            </a>

                        </div>

                    </div>

                </form>

            </div>

            <!-- Products table -->
            <div class="overflow-hidden rounded-2xl border border-[#263244] bg-[#151C26]">

                <div
                    class="flex flex-col justify-between gap-2 border-b border-[#263244] px-5 py-5 sm:flex-row sm:items-center sm:px-6">

                    <div>
                        <h2 class="text-base font-semibold text-white">
                            Список товаров
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Всего товаров: {{ $products->total() }}
                        </p>
                    </div>

                </div>

                @if ($products->isEmpty())

                    <div class="flex min-h-[280px] flex-col items-center justify-center px-5 text-center">

                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#202C3B] text-slate-400">

                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 7h18v13H3zM3 7l2-4h14l2 4M9 12h6" />
                            </svg>

                        </div>

                        <h3 class="mt-5 text-sm font-semibold text-white">
                            Товары не найдены
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            Попробуйте изменить параметры поиска или добавьте новый товар.
                        </p>

                        @if ($isAdmin)
                            <a href="{{ route('products.create') }}"
                                class="mt-5 text-sm font-semibold text-emerald-400 transition hover:text-emerald-300">
                                Добавить товар →
                            </a>
                        @endif

                    </div>
                @else
                    <div class="overflow-x-auto">

                        <table class="w-full min-w-[1050px] text-left">

                            <thead class="border-b border-[#263244] bg-[#101720]">

                                <tr>

                                    <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Товар
                                    </th>

                                    <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Штрихкод
                                    </th>

                                    <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Категория
                                    </th>

                                    <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Ед.
                                    </th>

                                    <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Цена
                                    </th>

                                    <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Остаток
                                    </th>

                                    <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Мин. остаток
                                    </th>

                                    <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Статус
                                    </th>

                                    @if ($isAdmin)
                                        <th
                                            class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                            Действия
                                        </th>
                                    @endif

                                </tr>

                            </thead>

                            <tbody class="divide-y divide-[#263244]">

                                @foreach ($products as $product)
                                    <tr class="transition hover:bg-[#1B2635]/60">

                                        <!-- Name -->
                                        <td class="px-5 py-5">
                                            <p class="text-sm font-semibold text-slate-200">
                                                {{ $product->name }}
                                            </p>
                                        </td>

                                        <!-- Barcode -->
                                        <td class="px-5 py-5 text-sm text-slate-400">
                                            {{ $product->barcode ?: '—' }}
                                        </td>

                                        <!-- Category -->
                                        <td class="px-5 py-5 text-sm text-slate-400">
                                            {{ $product->category->name }}
                                        </td>

                                        <!-- Unit -->
                                        <td class="px-5 py-5 text-sm text-slate-400">
                                            {{ ['pcs' => 'шт.', 'kg' => 'кг', 'l' => 'л.'][$product->unit] ?? $product->unit }}
                                        </td>

                                        <!-- Price -->
                                        <td class="px-5 py-5 whitespace-nowrap text-sm font-medium text-slate-200">
                                            {{ number_format((float) $product->sale_price, 2, '.', ' ') }} TJS
                                        </td>

                                        <!-- Stock -->
                                        <td class="px-5 py-5 whitespace-nowrap text-sm text-slate-300">
                                            {{ rtrim(rtrim(number_format((float) $product->stock_quantity, 3, '.', ' '), '0'), '.') }}
                                            {{ ['pcs' => 'шт.', 'kg' => 'кг', 'l' => 'л.'][$product->unit] ?? $product->unit }}
                                        </td>

                                        <td class="px-5 py-5 whitespace-nowrap">

                                            <p class="text-sm text-slate-300">
                                                {{ number_format((float) $product->min_stock_quantity, 3, '.', ' ') }}
                                                {{ ['pcs' => 'шт.', 'kg' => 'кг', 'l' => 'л.'][$product->unit] ?? $product->unit }}
                                            </p>

                                            @if (
                                                (float) $product->min_stock_quantity > 0 &&
                                                    (float) $product->stock_quantity <= (float) $product->min_stock_quantity)
                                                <span class="mt-1 inline-block text-xs font-medium text-red-400">
                                                    Ниже минимума
                                                </span>
                                            @endif

                                        </td>

                                        <!-- Status -->
                                        <td class="px-5 py-5">

                                            @if ($product->is_active)
                                                <span
                                                    class="inline-flex items-center gap-2 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-medium text-emerald-400">

                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>

                                                    Активен
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-2 rounded-full border border-slate-500/20 bg-slate-500/10 px-3 py-1.5 text-xs font-medium text-slate-400">

                                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>

                                                    Неактивен
                                                </span>
                                            @endif

                                        </td>

                                        <!-- Actions -->
                                        @if ($isAdmin)
                                            <td class="px-5 py-5">

                                                <div class="flex items-center justify-end gap-2">

                                                    <a href="{{ route('products.edit', $product) }}"
                                                        title="Редактировать"
                                                        class="rounded-lg border border-[#334155] p-2 text-slate-400 transition hover:border-emerald-500/40 hover:bg-emerald-500/10 hover:text-emerald-400">

                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                            stroke-width="1.8" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="m16 4 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z" />
                                                        </svg>

                                                    </a>

                                                    <form action="{{ route('products.toggle-status', $product) }}"
                                                        method="POST">

                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                            title="{{ $product->is_active ? 'Деактивировать' : 'Активировать' }}"
                                                            class="rounded-lg border p-2 transition
                                                            {{ $product->is_active
                                                                ? 'border-[#334155] text-slate-400 hover:border-red-500/40 hover:bg-red-500/10 hover:text-red-400'
                                                                : 'border-emerald-500/20 text-emerald-400 hover:bg-emerald-500/10' }}">

                                                            @if ($product->is_active)
                                                                <svg class="h-4 w-4" fill="none"
                                                                    stroke="currentColor" stroke-width="1.8"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        d="M6 6l12 12M18 6 6 18" />
                                                                </svg>
                                                            @else
                                                                <svg class="h-4 w-4" fill="none"
                                                                    stroke="currentColor" stroke-width="1.8"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                                                                </svg>
                                                            @endif

                                                        </button>

                                                    </form>

                                                </div>

                                            </td>
                                        @endif

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    @if ($products->hasPages())
                        <div class="border-t border-[#263244] px-5 py-4 sm:px-6">
                            {{ $products->withQueryString()->links() }}
                        </div>
                    @endif

                @endif

            </div>

        </div>

    </div>

</x-app-layout>
