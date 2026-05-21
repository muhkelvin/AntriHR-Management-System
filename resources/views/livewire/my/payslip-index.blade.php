<div>
    <x-page-header title="Slip Gaji Saya" :breadcrumbs="['Dashboard' => route('dashboard'), 'Slip Gaji' => null]" />

    <x-card>
        <x-slot:header>
            <h3 class="text-base font-semibold text-slate-800">Riwayat Slip Gaji</h3>
        </x-slot:header>

        @if(isset($payslips) && $payslips->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($payslips as $slip)
                    <div class="p-5 rounded-xl border border-slate-200 bg-white hover:border-primary-300 hover:shadow-md transition-all group">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-4">
                                <div class="h-12 w-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                    <i data-lucide="banknote" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900">Periode {{ \Carbon\Carbon::create($slip->payrollPeriod->year, $slip->payrollPeriod->month, 1)->format('F Y') }}</h4>
                                    <p class="text-sm text-slate-500 mt-0.5">Take Home Pay: <span class="font-semibold text-slate-700">Rp {{ number_format($slip->net_salary ?? 0, 0, ',', '.') }}</span></p>
                                </div>
                            </div>
                            <button class="p-2 text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors group-hover:text-primary-500" title="Download PDF" onclick="alert('Fitur Download PDF Slip Gaji (DomPDF) segera aktif.')">
                                <i data-lucide="download-cloud" class="w-5 h-5"></i>
                            </button>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-100 flex justify-between text-xs text-slate-500">
                            <span>Status: <x-badge color="success">Sudah Dibayar</x-badge></span>
                            <span>Ref: #PAY-{{ $slip->id }}-{{ date('Y') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state title="Belum Ada Slip Gaji" description="Anda belum memiliki riwayat slip gaji di sistem." icon="file-text" />
        @endif
    </x-card>
</div>
