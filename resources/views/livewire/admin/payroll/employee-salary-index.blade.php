<div>
    <x-page-header title="Data Gaji Karyawan" :breadcrumbs="['Dashboard' => route('dashboard'), 'Payroll' => route('admin.payroll.index'), 'Gaji Karyawan' => null]">
    </x-page-header>

    <x-card>
        <x-slot:header>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <h3 class="text-base font-semibold text-slate-800">Daftar Gaji Karyawan</h3>
                <div class="w-full sm:w-72 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
                    </div>
                    <input type="text" wire:model.live.debounce.300ms="search" class="block w-full rounded-lg border-slate-200 pl-10 sm:text-sm focus:ring-primary-500 focus:border-primary-500" placeholder="Cari NIK atau Nama...">
                </div>
            </div>
        </x-slot:header>

        <div class="overflow-x-auto">
            <x-table>
                <x-slot:header>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Karyawan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jabatan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Gaji Pokok Terakhir</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                </x-slot:header>

                @foreach($employees as $employee)
                    <tr class="hover:bg-slate-50 transition-colors" wire:key="employee-{{ $employee->id }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <x-avatar name="{{ $employee->full_name }}" size="sm" />
                                <div>
                                    <div class="font-medium text-slate-900">{{ $employee->full_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $employee->nik }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            {{ $employee->position->name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($employee->salaries->isNotEmpty())
                                <span class="font-semibold text-slate-700">Rp {{ number_format($employee->salaries->first()->base_salary, 0, ',', '.') }}</span>
                                <div class="text-xs text-slate-400 mt-1">Efektif: {{ $employee->salaries->first()->effective_date->format('d M Y') }}</div>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-rose-50 text-rose-700 text-xs font-medium border border-rose-100">Belum Diset</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <x-button variant="primary" size="sm" icon="pen-tool" wire:click="editSalary({{ $employee->id }})">Atur Gaji</x-button>
                        </td>
                    </tr>
                @endforeach
                <x-slot:pagination>{{ $employees->links() }}</x-slot:pagination>
            </x-table>
        </div>
    </x-card>

    <!-- Modal Edit Salary -->
    <x-modal name="edit-salary" title="Atur Gaji: {{ $employee_name }}">
        <form id="edit-salary-form" class="space-y-6" wire:submit.prevent="save">
            <!-- Base Salary -->
            <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">
                <label class="block text-sm font-semibold text-slate-800 mb-2">Gaji Pokok</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-slate-500 sm:text-sm font-medium">Rp</span>
                    </div>
                    <input type="number" wire:model="base_salary" min="0" step="1000" class="block w-full rounded-lg border-slate-200 pl-10 shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm" required>
                </div>
                @error('base_salary') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Salary Components -->
            @if($salaryComponents->count() > 0)
                <div>
                    <h4 class="text-sm font-semibold text-slate-800 mb-3 pb-2 border-b border-slate-100">Komponen Tambahan & Potongan</h4>
                    <div class="space-y-3">
                        @foreach($salaryComponents as $component)
                            <div class="flex items-center justify-between" wire:key="comp-{{ $component->id }}">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-slate-700">{{ $component->name }}</span>
                                    @if(stripos($component->type, '-') !== false || stripos($component->name, 'potongan') !== false)
                                        <span class="text-[10px] uppercase font-bold px-1.5 py-0.5 rounded bg-rose-100 text-rose-700">Potongan (-)</span>
                                    @else
                                        <span class="text-[10px] uppercase font-bold px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700">Tunjangan (+)</span>
                                    @endif
                                </div>
                                <div class="relative w-40">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                        <span class="text-slate-400 text-xs">Rp</span>
                                    </div>
                                    <input type="number" wire:model="component_amounts.{{ $component->id }}" min="0" step="1000" class="block w-full rounded-md border-slate-200 pl-8 py-1.5 shadow-sm focus:ring-primary-500 focus:border-primary-500 text-sm" placeholder="0">
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p class="text-xs text-slate-500 mt-3 flex gap-1 items-start">
                        <i data-lucide="info" class="w-4 h-4 shrink-0"></i>
                        Kosongkan atau isi dengan 0 jika karyawan tidak mendapatkan komponen ini.
                    </p>
                </div>
            @endif

            <x-slot:footer>
                <x-button variant="ghost" type="button" x-data @click="$dispatch('close-modal', 'edit-salary')">Batal</x-button>
                <x-button variant="primary" type="submit" form="edit-salary-form">
                    <span wire:loading.remove wire:target="save">Simpan Pengaturan</span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </x-button>
            </x-slot:footer>
        </form>
    </x-modal>
</div>
