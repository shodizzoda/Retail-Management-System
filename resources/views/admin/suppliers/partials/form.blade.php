@php
    $isEditing = $supplier !== null;
@endphp

<form action="{{ $isEditing ? route('suppliers.update', $supplier) : route('suppliers.store') }}" method="POST"
    class="overflow-hidden rounded-2xl border border-[#263244] bg-[#151C26]">

    @csrf

    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="space-y-6 p-5 sm:p-7">

        <div>
            <h2 class="text-base font-semibold text-white">
                Основная информация
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Укажите название и контактные данные поставщика.
            </p>
        </div>

        <!-- Name -->
        <div>

            <label for="name" class="mb-2 block text-sm font-medium text-slate-300">
                Название поставщика
                <span class="text-red-400">*</span>
            </label>

            <input type="text" id="name" name="name" value="{{ old('name', $supplier?->name) }}"
                placeholder="Например: ООО Сомон" maxlength="255" required autofocus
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

        <!-- Contacts -->
        <div>

            <label for="contacts" class="mb-2 block text-sm font-medium text-slate-300">
                Контакты
            </label>

            <input type="text" id="contacts" name="contacts" value="{{ old('contacts', $supplier?->contacts) }}"
                placeholder="Телефон, email или контактное лицо" maxlength="255"
                class="w-full rounded-xl border bg-[#0F1722] px-4 py-3 text-sm text-slate-100 placeholder-slate-600 outline-none transition
                @error('contacts')
                    border-red-500/60 focus:border-red-500 focus:ring-2 focus:ring-red-500/10
                @else
                    border-[#334155] focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10
                @enderror">

            @error('contacts')
                <p class="mt-2 text-xs text-red-400">
                    {{ $message }}
                </p>
            @enderror

        </div>

    </div>

    <div
        class="flex flex-col-reverse justify-end gap-3 border-t border-[#263244] bg-[#101720] px-5 py-4 sm:flex-row sm:px-7">

        <a href="{{ route('suppliers.index') }}"
            class="inline-flex items-center justify-center rounded-xl border border-[#334155] px-5 py-3 text-sm font-medium text-slate-300 transition hover:bg-[#202C3B] hover:text-white">

            Отмена

        </a>

        <button type="submit"
            class="inline-flex items-center justify-center rounded-xl bg-emerald-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/10 transition hover:bg-emerald-400">

            {{ $isEditing ? 'Сохранить изменения' : 'Создать поставщика' }}

        </button>

    </div>

</form>
