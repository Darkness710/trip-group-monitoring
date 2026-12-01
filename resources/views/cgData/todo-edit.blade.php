<x-layouts::app :title="__('Edit Kegiatan')">

    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

        <div>
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">Edit Kegiatan</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Ubah data kegiatan grup.</p>
        </div>

        @if ($errors->any())
            <div class="rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-600 dark:border-red-800 dark:bg-red-950 dark:text-red-300">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('todo.update', $todo) }}" class="flex flex-col gap-4">   {{-- HARUS SAMA: route todo.update --}}
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-3 rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">

                <div class="flex flex-col gap-1">
                    <label class="text-sm text-gray-600 dark:text-gray-300">Grup</label>
                    <select name="grup_id"   {{-- HARUS SAMA: name = kolom grup_id --}}
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        @foreach ($groups as $group)
                            <option value="{{ $group->id }}" @selected(old('grup_id', $todo->grup_id) == $group->id)>
                                {{ $group->group_name }}   {{-- HARUS SAMA: kolom group_name --}}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1">
                        <label class="text-sm text-gray-600 dark:text-gray-300">Tanggal</label>
                        <input type="date" name="activity_date"
                            value="{{ old('activity_date', $todo->activity_date->format('Y-m-d')) }}"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:[color-scheme:dark]">
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-sm text-gray-600 dark:text-gray-300">Waktu</label>
                        <input type="time" name="activity_time"
                            value="{{ old('activity_time', substr($todo->activity_time, 0, 5)) }}"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:[color-scheme:dark]">
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm text-gray-600 dark:text-gray-300">Kegiatan</label>
                    <input type="text" name="activity" value="{{ old('activity', $todo->activity) }}"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-400 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('todo') }}"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                    Batal
                </a>
                <button type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</x-layouts::app>