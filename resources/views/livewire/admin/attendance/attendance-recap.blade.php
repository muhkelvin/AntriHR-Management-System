<div>
    <x-page-header title="Rekapitulasi Kehadiran" :breadcrumbs="['Dashboard' => route('dashboard'), 'Kehadiran' => route('admin.attendance.index'), 'Rekap' => null]">
        <x-slot:actions>
            <x-button variant="secondary" icon="arrow-left" onclick="window.history.back()">Kembali</x-button>
            <x-button variant="primary" icon="printer" onclick="window.print()">Cetak Halaman</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-card>
        <!-- Filter Bar -->
        <div class="flex flex-col md:flex-row md:items-end gap-4 mb-6 pb-6 border-b border-slate-100">
            <div class="w-full md:w-64">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Bulan & Tahun</label>
                <input type="month" wire:model.live="month" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 sm:text-sm text-slate-900">
            </div>
            <div class="flex-1">
                <x-input name="search" wire:model.live.debounce.300ms="search" icon="search" placeholder="Cari nama karyawan..." />
            </div>
        </div>

        @if($employees->count() > 0)
            <div class="overflow-x-auto rounded-lg border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Karyawan</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Divisi</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-emerald-600 uppercase tracking-wider">Total Hadir</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-amber-500 uppercase tracking-wider">Total Terlambat</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-rose-500 uppercase tracking-wider">Total Alpha/Absen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach($employees as $emp)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <x-avatar name="{{ $emp->full_name }}" size="sm" />
                                        <span class="font-bold text-slate-900">{{ $emp->full_name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                    {{ $emp->division->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 font-bold text-sm">
                                        {{ $recap[$emp->id]['present'] ?? 0 }} Hari
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-amber-100 text-amber-700 font-bold text-sm">
                                        {{ $recap[$emp->id]['late'] ?? 0 }} Hari
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-rose-100 text-rose-700 font-bold text-sm">
                                        {{ $recap[$emp->id]['absent'] ?? 0 }} Hari
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="px-6 py-4 bg-white border-t border-slate-200">
                    {{ $employees->links() }}
                </div>
            </div>
        @else
            <x-empty-state 
                title="Data Tidak Ditemukan" 
                description="Karyawan tidak ditemukan berdasarkan filter pencarian." 
                icon="users" 
            />
        @endif
    </x-card>
</div>
