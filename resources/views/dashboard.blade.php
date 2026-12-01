<x-layouts::app :title="__('Dashboard')">

    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl"
         x-data
         x-init="setInterval(() => { if (!document.activeElement.matches('input, select')) location.reload() }, 60000)">   {{-- refresh tiap 1 menit agar jadwal berganti otomatis --}}

        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">

            <div class="border-b border-gray-200 p-4 dark:border-gray-700">
                <h1 class="text-xl font-semibold text-gray-800 dark:text-white">Kegiatan Grup</h1>
            </div>

            {{-- Filter --}}
            <form method="GET" action="{{ route('dashboard') }}"   {{-- HARUS SAMA: route dashboard --}}
                  class="flex flex-wrap items-center gap-3 p-4">

                <input type="text" name="q" value="{{ request('q') }}"   {{-- HARUS SAMA: name "q" = $request->q --}}
                    placeholder="Cari nama grup..."
                    class="min-w-48 flex-1 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-400
                           focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white">

                <input type="date" name="date" value="{{ request('date') }}"   {{-- HARUS SAMA: name "date" = $request->date --}}
                    onchange="this.form.submit()"
                    class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900
                           focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:[color-scheme:dark]">

                <select name="supervisor" onchange="this.form.submit()"   {{-- HARUS SAMA: name "supervisor" = $request->supervisor --}}
                    class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900
                           focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">Semua Supervisor</option>
                    @foreach ($supervisors as $s)   {{-- HARUS SAMA: $supervisors dari compact() --}}
                        <option value="{{ $s }}" @selected(request('supervisor') === $s)>{{ $s }}</option>
                    @endforeach
                </select>

                <select name="activity" onchange="this.form.submit()"   {{-- HARUS SAMA: name "activity" = $request->activity --}}
                    class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900
                           focus:border-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">Semua Kegiatan</option>
                    @foreach ($activityOptions as $a)   {{-- HARUS SAMA: $activityOptions dari compact() --}}
                        <option value="{{ $a }}" @selected(request('activity') === $a)>{{ $a }}</option>
                    @endforeach
                </select>

                @if (request()->filled('q') || request()->filled('date') || request()->filled('supervisor') || request()->filled('activity'))
                    <a href="{{ route('dashboard') }}"
                       class="px-3 py-2 text-sm text-gray-600 hover:underline dark:text-gray-300">Reset</a>
                @endif
            </form>

            {{-- Tabel --}}
            @if ($cards->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-600 dark:bg-gray-900 dark:text-gray-300">
                            <tr>
                                <th class="px-4 py-3">No</th>
                                <th class="px-4 py-3">Nama Grup</th>
                                <th class="px-4 py-3">Pax</th>
                                <th class="px-4 py-3">Pembimbing</th>
                                <th class="px-4 py-3">Tgl &amp; Waktu</th>
                                <th class="px-4 py-3">Hari</th>
                                <th class="px-4 py-3">Kegiatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach ($cards as $card)
                                <tr class="text-gray-800 dark:text-gray-200">
                                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 font-semibold">{{ $card['group']->group_name }}</td>   {{-- HARUS SAMA: kolom group_name --}}
                                    <td class="px-4 py-3">{{ $card['group']->pax }}</td>                        {{-- HARUS SAMA: kolom pax --}}
                                    <td class="px-4 py-3">{{ $card['group']->supervisor }}</td>                 {{-- HARUS SAMA: kolom supervisor --}}
                                    <td class="px-4 py-3">
                                        {{ $card['at']->locale('id')->isoFormat('DD MMM YYYY') }}
                                        @unless ($card['free']) • {{ $card['at']->format('H:i') }} @endunless
                                    </td>
                                    <td class="px-4 py-3">{{ $card['at']->locale('id')->isoFormat('dddd') }}</td>
                                    <td class="px-4 py-3 {{ $card['free'] ? 'text-gray-500 italic dark:text-gray-400' : 'font-medium' }}">
                                        {{ $card['activity'] }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex min-h-40 items-center justify-center p-6 text-sm text-gray-500 dark:text-gray-400">
                    Tidak ada kegiatan grup dalam 3 hari ke depan.
                </div>
            @endif
        </div>
    </div>

</x-layouts::app>