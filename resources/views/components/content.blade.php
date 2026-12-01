<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

    {{-- Bagian 1: Judul --}}
    <div class="flex items-start justify-between gap-4 p-4">

        <div>
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
                {{ $title }}
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ $description }}
            </p>
        </div>
        @if (!empty($addEvent))
            <button type="button" x-data @click="$dispatch('{{ $addEvent }}')"
                class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                <flux:icon name="plus" class="mr-2 size-4" /> Tambah {{ $title }}
            </button>
        @else
            <a href="{{ $addHref ?? '#' }}"
                class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                <flux:icon name="plus" class="mr-2 size-4" /> Tambah {{ $title }}
            </a>
        @endif
    </div>

    {{-- Bagian 2: Filter --}}
    {{-- Bagian 2: Filter --}}
    <div class="rounded-xl border border-gray-200 bg-white p-4
            dark:border-gray-700 dark:bg-gray-800">

        @isset($filter)
            {{-- HARUS SAMA: nama slot "filter" = <x-slot:filter> di halaman pemakai --}}
            {{ $filter }}
        @else
            {{-- Filter bawaan (dipakai groups): isinya sama seperti sebelumnya --}}
            <div class="flex flex-wrap items-end gap-3">

                <div class="flex flex-col gap-1">
                    <label class="text-sm text-gray-600 dark:text-gray-300">Cari</label>
                    <input type="text" placeholder="Kata kunci..."
                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:outline-none
                           dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm text-gray-600 dark:text-gray-300">Status</label>
                    <select
                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:outline-none
                           dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        <option value="">Semua</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="button" class="rounded-lg bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">
                        Terapkan
                    </button>
                    <button type="button"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50
                           dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                        Reset
                    </button>
                </div>

            </div>
        @endisset
    </div>

    {{-- Bagian 3: Data --}}
    <div
        class="flex-1 overflow-auto rounded-xl border border-gray-200
                bg-white dark:border-gray-700 dark:bg-gray-800">

        {{ $slot }}

    </div>

    {{-- Bagian 4: Pagination (opsional) --}}
    @if (isset($paginator) && $paginator->hasPages())
        {{-- HARUS SAMA: nama prop "paginator" = :paginator="..." di halaman pemakai --}}
        <div class="px-1 pb-2">
            {{ $paginator->links() }}
        </div>
    @endif
</div>
