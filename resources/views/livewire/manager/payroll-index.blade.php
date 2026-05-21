<div>
    <x-page-header title="Gaji Tim" :breadcrumbs="['Dashboard' => route('dashboard'), 'Gaji Tim' => null]" />

    <x-card>
        <x-slot:header>
            <h3 class="text-base font-semibold text-slate-800">Ringkasan Gaji Bulanan Tim (Terbaru)</h3>
        </x-slot:header>

        @if($team->count() > 0)
            <x-table>
                <x-slot:header>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Karyawan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Periode Payroll Terakhir</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Tunjangan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Potongan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Gaji Bersih (Net)</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                </x-slot:header>

                @foreach($team as $member)
                    @php $payroll = $payrolls->get($member->id); @endphp
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <x-avatar name="{{ $member->full_name }}" size="sm" />
                                <div>
                                    <div class="font-medium text-slate-900">{{ $member->full_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $member->position->name ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                            @if($payroll && $payroll->payrollPeriod)
                                <div class="font-medium">{{ \Carbon\Carbon::create($payroll->payrollPeriod->year, $payroll->payrollPeriod->month, 1)->format('F Y') }}</div>
                                <div class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($payroll->payrollPeriod->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($payroll->payrollPeriod->end_date)->format('d M Y') }}</div>
                            @else
                                <span class="italic text-slate-400">Belum ada data</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($payroll)
                                <span class="text-emerald-600 font-medium text-sm">+ Rp {{ number_format($payroll->total_allowances, 0, ',', '.') }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($payroll)
                                <span class="text-rose-600 font-medium text-sm">- Rp {{ number_format($payroll->total_deductions, 0, ',', '.') }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($payroll)
                                <span class="font-bold text-slate-800 text-sm">Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($payroll)
                                <x-button variant="ghost" size="sm" icon="eye" onclick="alert('Fitur Detail Slip Gaji (Mode Baca) untuk Manajer akan dikembangkan pada tahap selanjutnya.')">Detail</x-button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-table>
        @else
            <x-empty-state title="Tim Kosong" description="Anda tidak memiliki anggota tim." icon="users" />
        @endif
    </x-card>
</div>
