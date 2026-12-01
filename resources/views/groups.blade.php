<x-layouts::app :title="__('groups')">

    <x-content :title="__('groups')" description="Kelola data grup." :add-label="__('Tambah Kegiatan')" add-event="open-group-modal"
        :paginator="$groups"> {{-- BARU. HARUS SAMA: $groups dari compact() di index(), nama prop "paginator" di content.blade.php --}}

        <x-slot:filter> {{-- HARUS SAMA: nama slot "filter" = @isset($filter) di content.blade.php --}}
            <form method="GET" action="{{ route('groups') }}" {{-- HARUS SAMA: route groups --}}
                class="flex flex-wrap items-end gap-3">

                <div class="flex flex-col gap-1">
                    <label class="text-sm text-gray-600 dark:text-gray-300">Cari</label>
                    <input type="text" name="q" value="{{ request('q') }}" {{-- HARUS SAMA: name "q" = $request->q di controller --}}
                        placeholder="Nama grup atau supervisor..."
                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:outline-none
                           dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>

                @if (request()->filled('q'))
                    {{-- HARUS SAMA: name "q" di input Cari --}}
                    <a href="{{ route('groups') }}" {{-- HARUS SAMA: route groups --}}
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50
               dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                        Reset
                    </a>
                @endif
            </form>
        </x-slot:filter>
        @if (session('success'))
            {{-- HARUS SAMA: key 'success' di ->with('success', ...) pada controller --}}
            <div
                class="m-4 rounded-lg border border-green-300 bg-green-50 p-3 text-sm text-green-700 dark:border-green-800 dark:bg-green-950 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif
        @if ($groups->isNotEmpty())
            <table class="min-w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600 dark:bg-gray-900 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama Grup</th>
                        <th class="px-4 py-3">Pax</th>
                        <th class="px-4 py-3">Supervisor</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach ($groups as $group)
                        <tr class="text-gray-800 dark:text-gray-200">
                            <td class="px-4 py-3">{{ $groups->firstItem() + $loop->index }}</td> {{-- ganti {{ $loop->iteration }} --}}
                            <td class="px-4 py-3">{{ $group->group_name }}</td>
                            <td class="px-4 py-3">{{ $group->pax }}</td>
                            <td class="px-4 py-3">{{ $group->supervisor }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('groups.show', $group) }}" {{-- HARUS SAMA: route groups.show; $group = variabel @foreach --}}
                                        class="rounded-lg border border-gray-300 bg-gray-100 px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-200
                  dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">
                                        Detail
                                    </a>

                                    <a href="{{ route('groups.edit', $group) }}" {{-- HARUS SAMA: route groups.edit --}}
                                        class="rounded-lg border border-green-300 bg-green-50 px-3 py-1.5 text-sm text-green-700 hover:bg-green-100
                  dark:border-green-800 dark:bg-green-950 dark:text-green-400 dark:hover:bg-green-900">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('groups.destroy', $group) }}"
                                        {{-- HARUS SAMA: route groups.destroy --}}
                                        onsubmit="return confirm('Hapus grup ini beserta semua kegiatannya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center gap-1 rounded-lg border border-red-300 bg-red-50 px-3 py-1.5 text-sm text-red-600 hover:bg-red-100
                       dark:border-red-800 dark:bg-red-950 dark:text-red-400 dark:hover:bg-red-900">
                                            <flux:icon name="x-mark" class="size-4" /> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="flex h-full min-h-40 items-center justify-center text-sm text-gray-500 dark:text-gray-400">
                Belum ada data.
            </div>
        @endif
    </x-content>

    <div x-data="{ open: {{ $errors->any() ? 'true' : 'false' }} }" @open-group-modal.window="open = true">

        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.outside="open = false" class="w-full max-w-md rounded-xl bg-white p-6 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">Tambah Grup</h2>

                <form method="POST" action="{{ route('groups.store') }}" class="flex flex-col gap-4">
                    @csrf

                    <div class="flex flex-col gap-1">
                        <label class="text-sm text-gray-600 dark:text-gray-300">Nama Grup</label>
                        <input type="text" name="group_name" value="{{ old('group_name') }}"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        @error('group_name')
                            <span class="text-xs text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-sm text-gray-600 dark:text-gray-300">Pax</label>
                        <input type="number" name="pax" value="{{ old('pax') }}"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        @error('pax')
                            <span class="text-xs text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-sm text-gray-600 dark:text-gray-300">Supervisor</label>
                        <input type="text" name="supervisor" value="{{ old('supervisor') }}"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        @error('supervisor')
                            <span class="text-xs text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="open = false"
                            class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 dark:border-gray-600 dark:text-gray-200">
                            Batal
                        </button>
                        <button type="submit"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts::app>
