<div>
    <x-page-header title="Data Jadwal Shift" :breadcrumbs="['Dashboard' => route('dashboard'), 'Jadwal Shift' => null]">
        <x-slot:actions>
            <x-button variant="secondary" icon="users" onclick="window.location.href='{{ route('admin.shifts.mapping') }}'">Mapping Karyawan</x-button>
            <x-button variant="primary" icon="plus" x-data @click="$dispatch('open-modal', 'add-shift')">Tambah Shift</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <x-card>
                @if($shifts->count() > 0)
                    <x-table>
                        <x-slot:header>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Shift</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jam Masuk</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jam Keluar</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </x-slot:header>

                        @foreach($shifts as $shift)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500">
                                            <i data-lucide="{{ stripos($shift->name, 'malam') !== false ? 'moon' : 'sun' }}" class="w-4 h-4"></i>
                                        </div>
                                        <span class="font-medium text-slate-900">{{ $shift->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 text-sm font-medium border border-emerald-100">
                                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                        {{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-rose-50 text-rose-700 text-sm font-medium border border-rose-100">
                                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                        {{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end gap-2">
                                        <button class="p-1.5 text-slate-400 hover:text-primary-600 rounded-lg hover:bg-slate-100 transition-colors" title="Edit">
                                            <i data-lucide="edit" class="w-4 h-4"></i>
                                        </button>
                                        <button class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors" title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        <x-slot:pagination>{{ $shifts->links() }}</x-slot:pagination>
                    </x-table>
                @else
                    <x-empty-state title="Tidak Ada Master Shift" description="Data jadwal shift kosong. Buat jadwal shift pertama Anda." icon="clock" />
                @endif
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card>
                <div class="text-center p-4">
                    <div class="mx-auto h-16 w-16 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center mb-4">
                        <i data-lucide="calendar-range" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Rotasi Jadwal</h3>
                    <p class="text-sm text-slate-500 mt-2">Gunakan menu 'Mapping Karyawan' untuk mendistribusikan shift kerja ini ke setiap karyawan secara berkala.</p>
                </div>
            </x-card>
        </div>
    </div>

    <!-- Modal Tambah Shift -->
    <x-modal name="add-shift" title="Tambah Jam Shift Baru">
        <form id="add-shift-form" class="space-y-4" wire:submit.prevent="save">
            <x-input name="name" wire:model="name" label="Nama Shift" placeholder="Contoh: Shift Malam" :error="$errors->first('name')" required />
            <div class="grid grid-cols-2 gap-4">
                <x-input name="start_time" wire:model="start_time" type="time" label="Jam Masuk" :error="$errors->first('start_time')" required />
                <x-input name="end_time" wire:model="end_time" type="time" label="Jam Keluar" :error="$errors->first('end_time')" required />
            </div>
            <x-slot:footer>
                <x-button variant="ghost" type="button" x-data @click="$dispatch('close-modal', 'add-shift')">Batal</x-button>
                <x-button variant="primary" type="submit" form="add-shift-form">Simpan</x-button>
            </x-slot:footer>
        </form>
    </x-modal>
</div>
