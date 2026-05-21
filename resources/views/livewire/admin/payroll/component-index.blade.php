<div>
    <x-page-header title="Komponen Gaji" :breadcrumbs="['Dashboard' => route('dashboard'), 'Payroll' => route('admin.payroll.index'), 'Komponen' => null]">
        <x-slot:actions>
            <x-button variant="secondary" icon="arrow-left" onclick="window.history.back()">Kembali</x-button>
            <x-button variant="primary" icon="plus" x-data @click="$dispatch('open-modal', 'add-component')">Tambah Komponen</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <x-card>
                @if($components->count() > 0)
                    <div class="overflow-x-auto rounded-lg border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Komponen</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tipe</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Kena Pajak?</th>
                                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                @foreach($components as $comp)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="font-bold text-slate-900">{{ $comp->name }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($comp->type === 'fixed_allowance' || $comp->type === 'variable_allowance')
                                                <x-badge color="success">Tunjangan (+)</x-badge>
                                            @else
                                                <x-badge color="danger">Potongan (-)</x-badge>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($comp->is_taxable)
                                                <span class="text-xs text-rose-600 font-semibold bg-rose-50 px-2 py-1 rounded">Ya (PPh 21)</span>
                                            @else
                                                <span class="text-xs text-slate-500">Tidak</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex items-center justify-end gap-2">
                                                <button wire:click="edit({{ $comp->id }})" class="p-1.5 text-slate-400 hover:text-primary-600 rounded-lg hover:bg-slate-100 transition-colors" title="Edit">
                                                    <i data-lucide="edit" class="w-4 h-4"></i>
                                                </button>
                                                <button wire:click="delete({{ $comp->id }})" wire:confirm="Yakin ingin menghapus komponen ini?" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors" title="Hapus">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="px-6 py-4 bg-white border-t border-slate-200">
                            {{ $components->links() }}
                        </div>
                    </div>
                @else
                    <x-empty-state 
                        title="Belum Ada Komponen" 
                        description="Tambahkan komponen tunjangan (allowance) atau potongan (deduction) pertama Anda." 
                        icon="layers" 
                    />
                @endif
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card class="bg-primary-50">
                <div class="p-2">
                    <div class="mx-auto h-12 w-12 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center mb-4">
                        <i data-lucide="calculator" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-primary-900 mb-2">Master Komponen Gaji</h3>
                    <p class="text-sm text-primary-700">Gunakan Master Komponen ini untuk mendefinisikan Tunjangan (seperti Uang Makan, Transport) dan Potongan (seperti Denda Keterlambatan, Kas). Nantinya, komponen ini akan di-assign ke tiap Karyawan di menu Gaji Karyawan.</p>
                </div>
            </x-card>
        </div>
    </div>

    <!-- Modal Tambah Komponen -->
    <x-modal name="add-component" title="{{ $edit_id ? 'Edit Komponen' : 'Tambah Komponen Baru' }}">
        <form class="space-y-4" wire:submit="save">
            <div>
                <x-input name="name" wire:model="name" label="Nama Komponen" placeholder="Contoh: Tunjangan Transport" required />
                @error('name') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tipe Komponen</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="cursor-pointer">
                        <input type="radio" wire:model="type" value="fixed_allowance" class="peer sr-only" name="type">
                        <div class="rounded-lg border border-slate-200 p-4 hover:bg-slate-50 peer-checked:border-emerald-500 peer-checked:bg-emerald-50">
                            <span class="block text-sm font-medium text-emerald-700">Tunjangan (+)</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" wire:model="type" value="deduction" class="peer sr-only" name="type">
                        <div class="rounded-lg border border-slate-200 p-4 hover:bg-slate-50 peer-checked:border-rose-500 peer-checked:bg-rose-50">
                            <span class="block text-sm font-medium text-rose-700">Potongan (-)</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <input type="checkbox" wire:model="is_taxable" id="taxable" class="w-5 h-5 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                <label for="taxable" class="text-sm font-medium text-slate-700">Dikenakan Pajak (PPh 21)?</label>
            </div>
            
            <x-slot:footer>
                <x-button variant="ghost" type="button" x-data @click="$dispatch('close-modal', 'add-component')">Batal</x-button>
                <x-button variant="primary" type="button" wire:click="save">
                    <span wire:loading.remove wire:target="save">Simpan Komponen</span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </x-button>
            </x-slot:footer>
        </form>
    </x-modal>
</div>
