<div>
    <x-page-header title="Kelola Jabatan (Posisi)" :breadcrumbs="['Dashboard' => route('dashboard'), 'Divisi' => route('admin.divisions.index'), 'Jabatan' => null]">
        <x-slot:actions>
            <x-button variant="primary" icon="plus" x-data @click="$dispatch('open-modal', 'add-position')">Tambah Jabatan</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <x-card>
                <div class="mb-4">
                    <x-input name="search" wire:model.live.debounce.300ms="search" icon="search" placeholder="Cari jabatan..." />
                </div>

                @if($positions->count() > 0)
                    <div class="overflow-x-auto rounded-lg border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Jabatan</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Berada di Divisi</th>
                                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                @foreach($positions as $pos)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="font-bold text-slate-900">{{ $pos->name }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-sm font-medium">
                                                <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                                                {{ $pos->division->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex items-center justify-end gap-2">
                                                <button wire:click="edit({{ $pos->id }})" class="p-1.5 text-slate-400 hover:text-primary-600 rounded-lg hover:bg-slate-100 transition-colors" title="Edit">
                                                    <i data-lucide="edit" class="w-4 h-4"></i>
                                                </button>
                                                <button wire:click="delete({{ $pos->id }})" wire:confirm="Yakin ingin menghapus jabatan ini?" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors" title="Hapus">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="px-6 py-4 bg-white border-t border-slate-200">
                            {{ $positions->links() }}
                        </div>
                    </div>
                @else
                    <x-empty-state 
                        title="Tidak Ada Jabatan" 
                        description="Belum ada data jabatan yang ditambahkan." 
                        icon="network" 
                    />
                @endif
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card class="bg-gradient-to-br from-slate-800 to-slate-900 text-white">
                <div class="p-2">
                    <div class="mx-auto h-12 w-12 bg-white/10 text-white rounded-full flex items-center justify-center mb-4">
                        <i data-lucide="info" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Relasi Jabatan & Divisi</h3>
                    <p class="text-sm text-slate-300">Setiap Karyawan harus memiliki 1 Jabatan spesifik. Pastikan Anda telah membuat Divisi terlebih dahulu sebelum membuat Jabatan di dalamnya.</p>
                </div>
            </x-card>
        </div>
    </div>

    <!-- Modal Tambah Posisi -->
    <x-modal name="add-position" title="{{ $edit_id ? 'Edit Jabatan' : 'Tambah Jabatan Baru' }}">
        <form class="space-y-4" wire:submit="save">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Divisi Induk</label>
                <select wire:model="division_id" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 sm:text-sm" required>
                    <option value="">-- Pilih Divisi --</option>
                    @foreach($divisions as $div)
                        <option value="{{ $div->id }}">{{ $div->name }}</option>
                    @endforeach
                </select>
                @error('division_id') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <x-input name="name" wire:model="name" label="Nama Jabatan" placeholder="Contoh: Frontend Developer" required />
                @error('name') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>
            
            <x-slot:footer>
                <x-button variant="ghost" type="button" x-data @click="$dispatch('close-modal', 'add-position')">Batal</x-button>
                <x-button variant="primary" type="button" wire:click="save">
                    <span wire:loading.remove wire:target="save">Simpan</span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </x-button>
            </x-slot:footer>
        </form>
    </x-modal>
</div>
