<x-layouts::app :title="__('Edit Grup')">

    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

        <div>
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">Edit Grup</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Ubah data grup.</p>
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

        <form method="POST" action="{{ route('groups.update', $group) }}" class="flex flex-col gap-4">   {{-- HARUS SAMA: route groups.update --}}
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-3 rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">

                <div class="flex flex-col gap-1">
                    <label class="text-sm text-gray-600 dark:text-gray-300">Nama Grup</label>
                    <input type="text" name="group_name" value="{{ old('group_name', $group->group_name) }}"   {{-- HARUS SAMA: name = kolom group_name --}}
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm text-gray-600 dark:text-gray-300">Pax</label>
                    <input type="number" name="pax" value="{{ old('pax', $group->pax) }}"   {{-- HARUS SAMA: name = kolom pax --}}
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm text-gray-600 dark:text-gray-300">Supervisor</label>
                    <input type="text" name="supervisor" value="{{ old('supervisor', $group->supervisor) }}"   {{-- HARUS SAMA: name = kolom supervisor --}}
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('groups') }}"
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