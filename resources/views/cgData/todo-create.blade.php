<x-layouts::app :title="__('Tambah Kegiatan')">

    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl"
         x-data="{
            groupNames: {{ Js::from($groups->pluck('group_name', 'id')) }},
            items: {{ Js::from(old('activities', [])) }},
            form: { grup_id: '', activity_date: '', activity_time: '', activity: '' },
            editingIndex: null,
            errors: {},

            init() {
                if (this.items.length) {
                    this.form.grup_id = this.items[this.items.length - 1].grup_id;
                }
            },

            formatDate(d) {
                return d ? d.split('-').reverse().join('-') : '';
            },

            formFilled() {
                return !!(this.form.activity_date || this.form.activity_time || this.form.activity.trim());
            },

            validateForm() {
                this.errors = {};
                if (!this.form.grup_id) this.errors.grup_id = 'Grup wajib dipilih.';
                if (!this.form.activity_date) this.errors.activity_date = 'Tanggal wajib diisi.';
                if (!this.form.activity_time) this.errors.activity_time = 'Waktu wajib diisi.';
                if (!this.form.activity.trim()) this.errors.activity = 'Nama kegiatan wajib diisi.';

                if (!this.errors.activity_time && this.items.some((it, i) =>
                    i !== this.editingIndex &&
                    it.grup_id == this.form.grup_id &&
                    it.activity_date === this.form.activity_date &&
                    it.activity_time === this.form.activity_time)) {
                    this.errors.activity_time = 'Grup ini sudah punya kegiatan pada tanggal dan waktu yang sama.';
                }

                return Object.keys(this.errors).length === 0;
            },

            resetForm() {
                this.form.activity_date = '';
                this.form.activity_time = '';
                this.form.activity = '';
            },

            addItem() {
                if (!this.validateForm()) return;

                if (this.editingIndex === null) {
                    this.items.push({ ...this.form });
                } else {
                    this.items.splice(this.editingIndex, 1, { ...this.form });
                    this.editingIndex = null;
                }

                this.resetForm();
            },

            editItem(i) {
                this.form = { ...this.items[i] };
                this.editingIndex = i;
                this.errors = {};
            },

            cancelEdit() {
                this.editingIndex = null;
                this.errors = {};
                this.resetForm();
            },

            removeItem(i) {
                this.items.splice(i, 1);
                if (this.editingIndex === i) {
                    this.cancelEdit();
                } else if (this.editingIndex !== null && i < this.editingIndex) {
                    this.editingIndex--;
                }
            },

            submitAll() {
                this.errors = {};

                if (this.items.length === 0) {
                    if (!this.validateForm()) return;
                    this.items.push({ ...this.form });
                }

                this.$nextTick(() => this.$refs.form.submit());
            }
         }">

        <div>
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">Tambah Kegiatan</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Tambahkan kegiatan ke daftar, lalu simpan semuanya sekaligus.</p>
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

        <form x-ref="form" method="POST" action="{{ route('todo.store') }}" @submit.prevent="submitAll()"
              class="flex flex-col gap-4">
            @csrf

            {{-- Data yang dikirim ke server: hanya dari daftar sementara --}}
            <template x-for="(item, i) in items" :key="'h' + i">
                <div>
                    <input type="hidden" :name="`activities[${i}][grup_id]`" :value="item.grup_id">
                    <input type="hidden" :name="`activities[${i}][activity_date]`" :value="item.activity_date">
                    <input type="hidden" :name="`activities[${i}][activity_time]`" :value="item.activity_time">
                    <input type="hidden" :name="`activities[${i}][activity]`" :value="item.activity">
                </div>
            </template>

            {{-- Form input kegiatan --}}
            <div class="flex flex-col gap-3 rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800"
                 @keydown.enter.prevent="addItem()">

                <div class="flex flex-col gap-1">
                    <label class="text-sm text-gray-600 dark:text-gray-300">Grup</label>
                    <select x-model="form.grup_id"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        <option value="">Pilih grup</option>
                        @foreach ($groups as $group)
                            <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                        @endforeach
                    </select>
                    <p x-show="errors.grup_id" x-text="errors.grup_id" class="text-xs text-red-500"></p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1">
                        <label class="text-sm text-gray-600 dark:text-gray-300">Tanggal</label>
                        <input type="date" x-model="form.activity_date"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:[color-scheme:dark]">
                        <p x-show="errors.activity_date" x-text="errors.activity_date" class="text-xs text-red-500"></p>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-sm text-gray-600 dark:text-gray-300">Waktu</label>
                        <input type="time" x-model="form.activity_time"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:[color-scheme:dark]">
                        <p x-show="errors.activity_time" x-text="errors.activity_time" class="text-xs text-red-500"></p>
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm text-gray-600 dark:text-gray-300">Kegiatan</label>
                    <input type="text" x-model="form.activity" placeholder="Contoh: Kunjungan ke museum"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-400 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                    <p x-show="errors.activity" x-text="errors.activity" class="text-xs text-red-500"></p>
                </div>

                <div class="flex gap-2">
                    <button type="button" @click="addItem()"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
                        x-text="editingIndex === null ? 'Tambah Kegiatan' : 'Simpan Perubahan'">
                    </button>
                    <button type="button" x-show="editingIndex !== null" @click="cancelEdit()"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                        Batal Edit
                    </button>
                </div>

                <p x-show="items.length && formFilled() && editingIndex === null" class="text-xs text-amber-600 dark:text-amber-400">
                    Data di form ini belum ditambahkan ke daftar, jadi tidak ikut tersimpan.
                </p>
            </div>

            {{-- Daftar kegiatan sementara --}}
            <div x-show="items.length" class="flex flex-col gap-2">
                <h2 class="text-sm font-semibold text-gray-700 dark:text-gray-200">
                    Daftar Kegiatan (<span x-text="items.length"></span>)
                </h2>

                <template x-for="(item, i) in items" :key="i">
                    <div class="flex items-center justify-between gap-3 rounded-lg border border-gray-200 bg-white p-3 text-sm dark:border-gray-700 dark:bg-gray-800"
                         :class="editingIndex === i ? 'ring-2 ring-blue-500' : ''">
                        <div class="flex min-w-0 flex-col text-gray-800 dark:text-gray-200">
                            <span class="font-medium">
                                <span x-text="i + 1"></span>. <span x-text="item.activity"></span>
                            </span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                <span x-text="groupNames[item.grup_id]"></span> ·
                                <span x-text="formatDate(item.activity_date)"></span> ·
                                <span x-text="item.activity_time"></span>
                            </span>
                        </div>

                        <div class="flex shrink-0 gap-3">
                            <button type="button" @click="editItem(i)"
                                class="text-blue-600 hover:underline dark:text-blue-400">Edit</button>
                            <button type="button" @click="removeItem(i)"
                                class="text-red-600 hover:underline dark:text-red-400">Hapus</button>
                        </div>
                    </div>
                </template>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('todo') }}"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">
                    Batal
                </a>
                <button type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Simpan Semua
                </button>
            </div>
        </form>
    </div>

</x-layouts::app>