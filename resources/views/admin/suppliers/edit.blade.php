<x-app-layout>

    <div class="min-h-screen bg-[#0B0F14] px-4 py-8 text-slate-100 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-3xl space-y-7">

            <div>
                <a href="{{ route('suppliers.index') }}"
                    class="inline-flex items-center gap-2 text-sm text-slate-500 transition hover:text-emerald-400">

                    <span>←</span>
                    Все поставщики

                </a>

                <p class="mt-6 text-xs font-bold uppercase tracking-[0.18em] text-emerald-400">
                    Supplier management
                </p>

                <h1 class="mt-2 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                    Редактирование поставщика
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Измените информацию о поставщике.
                </p>
            </div>

            @include('admin.suppliers.partials.form', [
                'supplier' => $supplier,
            ])

        </div>

    </div>

</x-app-layout>
