<x-app-layout>

    <div class="min-h-screen bg-[#0B0F14] px-4 py-8 text-slate-100 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-7xl space-y-7">

            <!-- Page heading -->
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-400">
                        Product catalog
                    </p>

                    <h1 class="mt-2 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Категории
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Управление категориями товаров магазина.
                    </p>
                </div>

                <a href="{{ route('categories.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/10 transition hover:bg-emerald-400">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                    </svg>

                    Добавить категорию
                </a>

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

            <!-- Categories table -->
            <div class="overflow-hidden rounded-2xl border border-[#263244] bg-[#151C26]">

                <div
                    class="flex flex-col justify-between gap-2 border-b border-[#263244] px-5 py-5 sm:flex-row sm:items-center sm:px-6">

                    <div>
                        <h2 class="text-base font-semibold text-white">
                            Список категорий
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Всего категорий: {{ $categories->total() }}
                        </p>
                    </div>

                </div>

                @if ($categories->isEmpty())

                    <div class="flex min-h-[280px] flex-col items-center justify-center px-5 text-center">

                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#202C3B] text-slate-400">

                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                            </svg>

                        </div>

                        <h3 class="mt-5 text-sm font-semibold text-white">
                            Категорий пока нет
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            Создайте первую категорию для каталога товаров.
                        </p>

                        <a href="{{ route('categories.create') }}"
                            class="mt-5 text-sm font-semibold text-emerald-400 transition hover:text-emerald-300">
                            Добавить категорию →
                        </a>

                    </div>
                @else
                    <div class="overflow-x-auto">

                        <table class="w-full min-w-[650px] text-left">

                            <thead class="border-b border-[#263244] bg-[#101720]">

                                <tr>
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Название
                                    </th>

                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Статус
                                    </th>

                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Дата создания
                                    </th>

                                    <th
                                        class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Действия
                                    </th>
                                </tr>

                            </thead>

                            <tbody class="divide-y divide-[#263244]">

                                @foreach ($categories as $category)
                                    <tr class="transition hover:bg-[#1B2635]/60">

                                        <td class="px-6 py-5">
                                            <p class="text-sm font-semibold text-slate-200">
                                                {{ $category->name }}
                                            </p>
                                        </td>

                                        <td class="px-6 py-5">

                                            @if ($category->is_active)
                                                <span
                                                    class="inline-flex items-center gap-2 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-xs font-medium text-emerald-400">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                                    Активна
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-2 rounded-full border border-slate-500/20 bg-slate-500/10 px-3 py-1.5 text-xs font-medium text-slate-400">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                    Неактивна
                                                </span>
                                            @endif

                                        </td>

                                        <td class="px-6 py-5 text-sm text-slate-400">
                                            {{ $category->created_at->format('d.m.Y') }}
                                        </td>

                                        <td class="px-6 py-5">

                                            <div class="flex items-center justify-end gap-2">

                                                <a href="{{ route('categories.edit', $category) }}"
                                                    class="rounded-lg border border-[#334155] p-2 text-slate-400 transition hover:border-emerald-500/40 hover:bg-emerald-500/10 hover:text-emerald-400"
                                                    title="Редактировать">

                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                        stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="m16 4 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z" />
                                                    </svg>

                                                </a>

                                                <form action="{{ route('categories.toggle-status', $category) }}"
                                                    method="POST">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        title="{{ $category->is_active ? 'Деактивировать' : 'Активировать' }}"
                                                        class="rounded-lg border p-2 transition
                                                            {{ $category->is_active
                                                                ? 'border-[#334155] text-slate-400 hover:border-red-500/40 hover:bg-red-500/10 hover:text-red-400'
                                                                : 'border-emerald-500/20 text-emerald-400 hover:bg-emerald-500/10' }}">

                                                        @if ($category->is_active)
                                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                                stroke-width="1.8" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M6 6l12 12M18 6 6 18" />
                                                            </svg>
                                                        @else
                                                            <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                                stroke-width="1.8" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M12 5v14m-7-7h14" />
                                                            </svg>
                                                        @endif

                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    @if ($categories->hasPages())
                        <div class="border-t border-[#263244] px-5 py-4 sm:px-6">
                            {{ $categories->links() }}
                        </div>
                    @endif

                @endif

            </div>

        </div>

    </div>

</x-app-layout>
