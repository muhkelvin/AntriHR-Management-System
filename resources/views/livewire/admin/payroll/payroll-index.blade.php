<div>
    <x-page-header title="Payroll Dashboard" :breadcrumbs="['Dashboard' => route('dashboard'), 'Payroll' => null]">
        <x-slot:actions>
            <x-button variant="secondary" icon="users" onclick="window.location.href='{{ route('admin.payroll.salaries.index') }}'">Gaji Karyawan</x-button>
            <x-button variant="secondary" icon="settings" onclick="window.location.href='{{ route('admin.payroll.components.index') }}'">Komponen Gaji</x-button>
            <x-button variant="primary" icon="play" x-data @click="$dispatch('open-modal', 'generate-payroll')">Generate Payroll</x-button>
        </x-slot:actions>
    </x-page-header>

    @if($activePeriod)
        <div class="mb-8 p-6 bg-gradient-to-br from-primary-600 to-primary-700 rounded-xl shadow-lg text-white flex items-center justify-between relative overflow-hidden">
            <i data-lucide="banknote" class="absolute -right-4 -bottom-4 w-40 h-40 opacity-10"></i>
            <div class="relative z-10">
                <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-xs font-semibold tracking-wider uppercase mb-3">
                    Active Period
                </span>
                <h2 class="text-3xl font-bold">{{ \Carbon\Carbon::create($activePeriod->year, $activePeriod->month, 1)->format('F Y') }}</h2>
                <p class="text-primary-100 mt-1">Periode: {{ \Carbon\Carbon::parse($activePeriod->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($activePeriod->end_date)->format('d M Y') }}</p>
            </div>
            <div class="relative z-10 text-right">
                <p class="text-primary-100 text-sm mb-1">Status Pembayaran</p>
                <div class="flex items-center gap-2 bg-white/20 px-4 py-2 rounded-lg">
                    <div class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></div>
                    <span class="font-semibold">{{ ucfirst($activePeriod->status) }}</span>
                </div>
                <x-button variant="ghost" class="mt-4 text-white hover:bg-white/10 hover:text-white border border-white/20">Review Payroll</x-button>
            </div>
        </div>
    @endif

    <x-card>
        <x-slot:header>
            <h3 class="text-base font-semibold text-slate-800">Riwayat Penggajian (Periode Sebelumnya)</h3>
        </x-slot:header>

        @if($periods->count() > 0)
            <x-table>
                <x-slot:header>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Bulan / Tahun</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Periode Cut-off</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Pembayaran</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                </x-slot:header>

                @foreach($periods as $period)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-medium text-slate-900">{{ \Carbon\Carbon::create($period->year, $period->month, 1)->format('F Y') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            {{ \Carbon\Carbon::parse($period->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($period->end_date)->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-bold text-slate-700">Rp {{ number_format($period->total_amount ?? 0, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($period->status === 'completed')
                                <x-badge color="emerald">Selesai</x-badge>
                            @elseif($period->status === 'processing' || $period->status === 'draft')
                                <x-badge color="amber">Menunggu</x-badge>
                            @else
                                <x-badge color="slate">{{ ucfirst($period->status) }}</x-badge>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <x-button variant="ghost" size="sm" icon="chevron-right">Detail</x-button>
                        </td>
                    </tr>
                @endforeach
                <x-slot:pagination>{{ $periods->links() }}</x-slot:pagination>
            </x-table>
        @else
            <x-empty-state 
                title="Belum Ada Data Payroll" 
                description="Sepertinya sistem belum pernah melakukan *generate* payroll. Anda bisa memulainya sekarang." 
                icon="banknote" 
            />
        @endif
    </x-card>

    <x-modal name="generate-payroll" title="Mulai Proses Penggajian">
        <form class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Bulan Payroll</label>
                <input type="month" wire:model="month" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 sm:text-sm text-slate-900" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <x-input name="start_date" wire:model="start_date" type="date" label="Cut-off Mulai" required />
                <x-input name="end_date" wire:model="end_date" type="date" label="Cut-off Selesai" required />
            </div>
            
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 flex gap-3 text-blue-700 text-sm mt-2">
                <i data-lucide="info" class="w-5 h-5 flex-shrink-0"></i>
                <p>Sistem akan secara otomatis mengambil seluruh data kehadiran, lembur, dan cuti di rentang periode Cut-off ini untuk dikalkulasikan.</p>
            </div>

            <x-slot:footer>
                <x-button variant="ghost" type="button" x-data @click="$dispatch('close-modal', 'generate-payroll')">Batal</x-button>
                <x-button variant="primary" type="button" wire:click="generate">
                    <span wire:loading.remove wire:target="generate">Mulai Kalkulasi</span>
                    <span wire:loading wire:target="generate">Memproses...</span>
                </x-button>
            </x-slot:footer>
        </form>
    </x-modal>
</div>
