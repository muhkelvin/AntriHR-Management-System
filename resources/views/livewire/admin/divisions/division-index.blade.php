<div>
    <x-page-header title="Data Divisi & Jabatan" :breadcrumbs="['Dashboard' => route('dashboard'), 'Divisi' => null]">
        <x-slot:actions>
            <x-button variant="secondary" icon="network" onclick="window.location.href='{{ route('admin.positions.index') }}'">Kelola Jabatan</x-button>
            <x-button variant="primary" icon="plus" x-data @click="$dispatch('open-modal', 'add-division')">Tambah Divisi</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Division List (2/3 width) -->
        <div class="lg:col-span-2">
            <x-card>
                <div class="mb-4">
                    <x-input name="search" wire:model.live.debounce.300ms="search" icon="search" placeholder="Cari divisi..." />
                </div>

                @if($divisions->count() > 0)
                    <div class="overflow-x-auto rounded-lg border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Divisi</th>
                                    <th class="px-6 py-3 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Jabatan</th>
                                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                @foreach($divisions as $div)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-3">
                                                <div class="h-10 w-10 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
                                                    <i data-lucide="layers" class="w-5 h-5"></i>
                                                </div>
                                                <span class="font-medium text-slate-900">{{ $div->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <x-badge color="slate">{{ $div->positions_count }} Jabatan</x-badge>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex items-center justify-end gap-2">
                                                <button wire:click="edit({{ $div->id }})" class="p-1.5 text-slate-400 hover:text-primary-600 rounded-lg hover:bg-slate-100 transition-colors" title="Edit">
                                                    <i data-lucide="edit" class="w-4 h-4"></i>
                                                </button>
                                                <button wire:click="delete({{ $div->id }})" wire:confirm="Yakin ingin menghapus divisi ini?" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors" title="Hapus">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="px-6 py-4 bg-white border-t border-slate-200">
                            {{ $divisions->links() }}
                        </div>
                    </div>
                @else
                    <x-empty-state 
                        title="Tidak Ada Divisi" 
                        description="Belum ada data divisi yang ditemukan." 
                        icon="network" 
                    />
                @endif
            </x-card>
        </div>

        <!-- Info/Quick Stats (1/3 width) -->
        <div class="space-y-6">
            <x-card>
                <div class="text-center p-4">
                    <div class="mx-auto h-16 w-16 bg-primary-50 text-primary-600 rounded-full flex items-center justify-center mb-4">
                        <i data-lucide="pie-chart" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Struktur Organisasi</h3>
                    <p class="text-sm text-slate-500 mt-2">Kelola susunan divisi dan jabatan pada perusahaan Anda. Pastikan setiap karyawan terkait dengan divisi dan jabatan yang tepat.</p>
                </div>
            </x-card>
        </div>
    </div>

    <!-- Modal Tambah Divisi -->
    <x-modal name="add-division" title="{{ $edit_id ? 'Edit Divisi' : 'Tambah Divisi Baru' }}">
        <form class="space-y-4" wire:submit="save">
            <div>
                <x-input name="name" wire:model="name" label="Nama Divisi" placeholder="Contoh: Human Resources" required />
                @error('name') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>
            <x-slot:footer>
                <x-button variant="ghost" type="button" x-data @click="$dispatch('close-modal', 'add-division')">Batal</x-button>
                <x-button variant="primary" type="button" wire:click="save">
                    <span wire:loading.remove wire:target="save">Simpan</span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </x-button>
            </x-slot:footer>
        </form>
    </x-modal>
</div>
