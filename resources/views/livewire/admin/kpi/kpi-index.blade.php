<div>
    <x-page-header title="Penilaian KPI (Key Performance Indicator)" :breadcrumbs="['Dashboard' => route('dashboard'), 'Penilaian KPI' => null]">
        <x-slot:actions>
            <x-button variant="secondary" icon="target" onclick="alert('Modul Template KPI Dinamis akan segera dikembangkan.')">Template KPI</x-button>
            <x-button variant="primary" icon="plus" x-data @click="$dispatch('open-modal', 'add-kpi')">Buka Periode Penilaian</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <x-stat-card title="Periode Aktif" value="Semester 1 - 2024" icon="calendar" color="primary" />
        <x-stat-card title="Rata-rata Nilai" value="85.4" icon="trending-up" color="success" trend="+2.1 vs last period" />
        <x-stat-card title="Menunggu Dinilai" value="12 Karyawan" icon="users" color="warning" />
    </div>

    <x-card>
        <x-slot:header>
            <h3 class="text-base font-semibold text-slate-800">Riwayat Periode KPI</h3>
        </x-slot:header>

        @if($periods->count() > 0)
            <x-table>
                <x-slot:header>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Periode</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Durasi</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                </x-slot:header>

                @foreach($periods as $period)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-medium text-slate-900">{{ $period->name }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            {{ \Carbon\Carbon::parse($period->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($period->end_date)->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($period->status === 'active')
                                <x-badge color="emerald">Aktif</x-badge>
                            @else
                                <x-badge color="slate">Selesai</x-badge>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <x-button variant="ghost" size="sm" icon="eye">Lihat Hasil</x-button>
                        </td>
                    </tr>
                @endforeach
                <x-slot:pagination>{{ $periods->links() }}</x-slot:pagination>
            </x-table>
        @else
            <x-empty-state title="Tidak Ada Data KPI" description="Belum ada periode penilaian KPI yang dibuka." icon="target" />
        @endif
    </x-card>

    <x-modal name="add-kpi" title="Buka Periode KPI Baru">
        <form class="space-y-4" onsubmit="event.preventDefault(); alert('Demonstrasi: Periode KPI berhasil dibuka.'); $dispatch('close-modal', 'add-kpi');">
            <x-input name="name" label="Nama Periode" placeholder="Contoh: Penilaian Semester 1 Tahun 2024" required />
            <div class="grid grid-cols-2 gap-4">
                <x-input name="start_date" type="date" label="Tanggal Mulai" required />
                <x-input name="end_date" type="date" label="Tanggal Selesai" required />
            </div>
            <x-slot:footer>
                <x-button variant="ghost" x-data @click="$dispatch('close-modal', 'add-kpi')">Batal</x-button>
                <x-button variant="primary" type="submit">Buka Penilaian</x-button>
            </x-slot:footer>
        </form>
    </x-modal>
</div>
