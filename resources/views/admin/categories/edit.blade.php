<x-app-layout>

    <div class="min-h-screen bg-[#0B0F14] px-4 py-8 text-slate-100 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-3xl space-y-7">

            <div>
                <a href="{{ route('categories.index') }}"
                    class="inline-flex items-center gap-2 text-sm text-slate-500 transition hover:text-emerald-400">

                    <span>←</span>
                    Все категории

                </a>

                <p class="mt-6 text-xs font-bold uppercase tracking-[0.18em] text-emerald-400">
                    Product catalog
                </p>

                <h1 class="mt-2 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                    Редактирование категории
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Измените название категории.
                </p>
            </div>

            @include('admin.categories.partials.form', [
                'category' => $category,
            ])

        </div>

    </div>

</x-app-layout>
