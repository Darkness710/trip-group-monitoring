<x-layouts::app :title="__('to do')">

    <x-content :title="__('Kegiatan')" description="Kelola jadwal kegiatan grup." :add-href="route('todo.create')" :paginator="$activities">

        <x-slot:filter> {{-- HARUS SAMA: nama slot "filter" = @isset($filter) di content.blade.php --}}
            <form method="GET" action="{{ route('todo') }}" {{-- HARUS SAMA: route todo --}} class="flex flex-wrap items-end gap-3">

                <div class="flex flex-col gap-1">
                    <label class="text-sm text-gray-600 dark:text-gray-300">Cari</label>
                    <input type="text" name="q" value="{{ request('q') }}" {{-- HARUS SAMA: name "q" = $request->q di controller --}}
                        placeholder="Nama kegiatan..."
                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:outline-none
                           dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm text-gray-600 dark:text-gray-300">Grup</label>
                    <select name="grup_id" {{-- HARUS SAMA: name "grup_id" = $request->grup_id di controller --}} onchange="this.form.submit()" {{-- BARU: kirim form langsung saat dropdown dipilih --}}
                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm
           focus:border-blue-500 focus:outline-none
           dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        <option value="">Semua grup</option>
                        @foreach ($groups as $group)
                            <option value="{{ $group->id }}" @selected(request('grup_id') == $group->id)>
                                {{ $group->group_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">
                        Terapkan
                    </button>
                    @if (request()->filled('q') || request()->filled('grup_id'))
                        {{-- HARUS SAMA: name "q" dan "grup_id" di form filter --}}
                        <a href="{{ route('todo') }}" {{-- HARUS SAMA: route todo --}}
                            class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50
               dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </x-slot:filter>

        {{-- sisanya (session success, tabel, dst.) tetap seperti semula --}}

        @if (session('success'))
            <div
                class="m-4 rounded-lg border border-green-300 bg-green-50 p-3 text-sm text-green-700 dark:border-green-800 dark:bg-green-950 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if ($activities->isNotEmpty())
            <table class="min-w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600 dark:bg-gray-900 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Grup</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Jam</th>
                        <th class="px-4 py-3">Kegiatan</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach ($activities as $activity)
                        <tr class="text-gray-800 dark:text-gray-200">
                            <td class="px-4 py-3">{{ $activities->firstItem() + $loop->index }}</td>
                            {{-- ganti {{ $loop->iteration }} --}}
                            <td class="px-4 py-3">{{ $activity->group?->group_name }}</td>
                            <td class="px-4 py-3">{{ $activity->activity_date->format('d-m-Y') }}</td>
                            <td class="px-4 py-3">{{ substr($activity->activity_time, 0, 5) }}</td>
                            <td class="px-4 py-3">{{ $activity->activity }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('todo.edit', $activity) }}" {{-- HARUS SAMA: route todo.edit; $activity = variabel @foreach --}}
                                        class="text-blue-600 hover:underline dark:text-blue-400">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('todo.destroy', $activity) }}"
                                        onsubmit="return confirm('Hapus kegiatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline dark:text-red-400">
                                            Hapus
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

</x-layouts::app>
