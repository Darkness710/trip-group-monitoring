<x-layouts::app :title="__('Detail Grup')">

    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">{{ $group->group_name }}</h1>   {{-- HARUS SAMA: kolom group_name --}}
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    {{ $group->pax }} pax · Supervisor: {{ $group->supervisor }}   {{-- HARUS SAMA: kolom pax, supervisor --}}
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('todo', ['grup_id' => $group->id]) }}"   {{-- HARUS SAMA: route todo dan query "grup_id" (filter di TodoController@index) --}}
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                    Kelola di Kegiatan
                </a>
                <a href="{{ route('groups') }}"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                    Kembali
                </a>
            </div>
        </div>

        <div class="overflow-auto rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            @if ($activities->isNotEmpty())   {{-- HARUS SAMA: $activities dari compact() di show() --}}
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600 dark:bg-gray-900 dark:text-gray-300">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Jam</th>
                            <th class="px-4 py-3">Kegiatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach ($activities as $activity)
                            <tr class="text-gray-800 dark:text-gray-200">
                                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3">{{ $activity->activity_date->format('d-m-Y') }}</td>
                                <td class="px-4 py-3">{{ substr($activity->activity_time, 0, 5) }}</td>
                                <td class="px-4 py-3">{{ $activity->activity }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="flex min-h-40 items-center justify-center text-sm text-gray-500 dark:text-gray-400">
                    Grup ini belum punya kegiatan.
                </div>
            @endif
        </div>
    </div>

</x-layouts::app>