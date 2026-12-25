<x-app-layout>

    <div class="min-h-screen bg-[#0B0F14] px-4 py-8 text-slate-100 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-4xl space-y-7">

            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-400">
                    Product catalog
                </p>

                <h1 class="mt-2 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                    Редактирование товара
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Изменение информации о товаре: {{ $product->name }}.
                </p>
            </div>

            @include('admin.products.partials.form', ['product' => $product])

        </div>

    </div>

</x-app-layout>
