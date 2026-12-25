@php
    $isEditing = $product !== null;
@endphp

<form action="{{ $isEditing ? route('products.update', $product) : route('products.store') }}" method="POST"
    class="overflow-hidden rounded-2xl border border-[#263244] bg-[#151C26]">

    @csrf

    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="space-y-7 p-5 sm:p-7">

        <!-- Basic information -->
        <div>
            <h2 class="text-base font-semibold text-white">
                Основная информация
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Заполните основные данные товара.
            </p>
        </div>

        <!-- Product name -->
        <div>

            <label for="name" class="mb-2 block text-sm font-medium text-slate-300">
                Название товара
                <span class="text-red-400">*</span>
            </label>

            <input type="text" id="name" name="name" value="{{ old('name', $product?->name) }}"
                placeholder="Например: Молоко 1 литр" maxlength="255" required autofocus
                class="w-full rounded-xl border bg-[#0F1722] px-4 py-3 text-sm text-slate-100 placeholder-slate-600 outline-none transition
                @error('name')
                    border-red-500/60 focus:border-red-500 focus:ring-2 focus:ring-red-500/10
                @else
                    border-[#334155] focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10
                @enderror">

            @error('name')
                <p class="mt-2 text-xs text-red-400">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- Barcode -->
        <div>

            <label for="barcode" class="mb-2 block text-sm font-medium text-slate-300">
                Штрихкод
            </label>

            <input type="text" id="barcode" name="barcode" value="{{ old('barcode', $product?->barcode) }}"
                placeholder="Введите штрихкод" maxlength="50"
                class="w-full rounded-xl border bg-[#0F1722] px-4 py-3 text-sm text-slate-100 placeholder-slate-600 outline-none transition
                @error('barcode')
                    border-red-500/60 focus:border-red-500 focus:ring-2 focus:ring-red-500/10
                @else
                    border-[#334155] focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10
                @enderror">

            @error('barcode')
                <p class="mt-2 text-xs text-red-400">
                    {{ $message }}
                </p>
            @enderror

            <p class="mt-2 text-xs text-slate-500">
                Необязательное поле. Если штрихкода нет, оставьте пустым.
            </p>

        </div>

        <!-- Category -->
        <div>

            <label for="category_id" class="mb-2 block text-sm font-medium text-slate-300">
                Категория
                <span class="text-red-400">*</span>
            </label>

            <select id="category_id" name="category_id" required
                class="w-full rounded-xl border bg-[#0F1722] px-4 py-3 text-sm text-slate-100 outline-none transition
    @error('category_id')
        border-red-500/60 focus:border-red-500 focus:ring-2 focus:ring-red-500/10
    @else
        border-[#334155] focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10
    @enderror">

                <option value="">Выберите категорию</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $product?->category_id) === (string) $category->id)>
                        {{ $category->name }}
                        @unless ($category->is_active)
                            — неактивная
                        @endunless
                        @if ($product?->category_id === $category->id)
                            (текущая категория)
                        @endif
                    </option>
                @endforeach

            </select>


            @error('category_id')
                <p class="mt-2 text-xs text-red-400">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- Unit and price -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

            <!-- Unit -->
            <div>

                <label for="unit" class="mb-2 block text-sm font-medium text-slate-300">
                    Единица измерения
                    <span class="text-red-400">*</span>
                </label>

                <select id="unit" name="unit" required
                    class="w-full rounded-xl border bg-[#0F1722] px-4 py-3 text-sm text-slate-100 outline-none transition
                    @error('unit')
                        border-red-500/60 focus:border-red-500 focus:ring-2 focus:ring-red-500/10
                    @else
                        border-[#334155] focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10
                    @enderror">

                    <option value="pcs" @selected(old('unit', $product?->unit ?? 'pcs') === 'pcs')>
                        Штуки (pcs)
                    </option>

                    <option value="kg" @selected(old('unit', $product?->unit) === 'kg')>
                        Килограммы (kg)
                    </option>

                    <option value="l" @selected(old('unit', $product?->unit) === 'l')>
                        Литры (l)
                    </option>

                </select>

                @error('unit')
                    <p class="mt-2 text-xs text-red-400">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <!-- Sale price -->
            <div>

                <label for="sale_price" class="mb-2 block text-sm font-medium text-slate-300">
                    Цена продажи (TJS)
                    <span class="text-red-400">*</span>
                </label>

                <input type="number" id="sale_price" name="sale_price"
                    value="{{ old('sale_price', $product?->sale_price) }}" placeholder="0.00" min="0.01"
                    step="0.01" required
                    class="w-full rounded-xl border bg-[#0F1722] px-4 py-3 text-sm text-slate-100 placeholder-slate-600 outline-none transition
                    @error('sale_price')
                        border-red-500/60 focus:border-red-500 focus:ring-2 focus:ring-red-500/10
                    @else
                        border-[#334155] focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10
                    @enderror">

                @error('sale_price')
                    <p class="mt-2 text-xs text-red-400">
                        {{ $message }}
                    </p>
                @enderror

            </div>

        </div>
        <!-- Minimum stock quantity -->
        <div>

            <label for="min_stock_quantity" class="mb-2 block text-sm font-medium text-slate-300">
                Минимальный остаток
                <span class="text-red-400">*</span>
            </label>

            <input type="number" id="min_stock_quantity" name="min_stock_quantity"
                value="{{ old('min_stock_quantity', $product?->min_stock_quantity ?? 0) }}" min="0"
                step="0.001" required placeholder="0.000"
                class="w-full rounded-xl border border-[#334155] bg-[#0F1722] px-4 py-3 text-sm text-slate-100 placeholder-slate-600 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10">

            @error('min_stock_quantity')
                <p class="mt-2 text-xs text-red-400">
                    {{ $message }}
                </p>
            @enderror

            <p class="mt-2 text-xs text-slate-500">
                При достижении этого остатка система покажет предупреждение.
            </p>

        </div>

        <!-- Stock information -->
        <div class="rounded-xl border border-[#263244] bg-[#101720] p-4">

            <div class="flex items-start gap-3">

                <div
                    class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-500/10 text-emerald-400">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>

                </div>

                <div>
                    <h3 class="text-sm font-semibold text-white">
                        Складской остаток
                    </h3>

                    @if ($isEditing)
                        <p class="mt-1 text-sm text-slate-400">
                            Текущий остаток:

                            <span class="font-semibold text-emerald-400">
                                {{ number_format((float) $product->stock_quantity, 3, '.', ' ') }}
                                {{ ['pcs' => 'шт.', 'kg' => 'кг', 'l' => 'л.'][$product->unit] ?? $product->unit }}
                            </span>

                            . Остаток нельзя изменить через форму редактирования товара.
                        </p>
                    @else
                        <p class="mt-1 text-sm text-slate-400">
                            Новый товар будет создан с остатком 0. Пополнение выполняется через закупки.
                        </p>
                    @endif

                </div>

            </div>

        </div>

    </div>

    <!-- Form footer -->
    <div
        class="flex flex-col-reverse justify-end gap-3 border-t border-[#263244] bg-[#101720] px-5 py-4 sm:flex-row sm:px-7">

        <a href="{{ route('products.index') }}"
            class="inline-flex items-center justify-center rounded-xl border border-[#334155] px-5 py-3 text-sm font-medium text-slate-300 transition hover:bg-[#202C3B] hover:text-white">
            Отмена
        </a>

        <button type="submit"
            class="inline-flex items-center justify-center rounded-xl bg-emerald-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/10 transition hover:bg-emerald-400">

            {{ $isEditing ? 'Сохранить изменения' : 'Создать товар' }}

        </button>

    </div>

</form>
