<div>
    <x-page-header title="Data Karyawan" :breadcrumbs="['Dashboard' => route('dashboard'), 'Karyawan' => null]">
        <x-slot:actions>
            <x-button variant="primary" icon="plus" x-data @click="$dispatch('open-modal', 'add-employee')">Tambah Karyawan</x-button>
        </x-slot:actions>
    </x-page-header>

    @if (session()->has('message'))
        <div class="mb-4 p-4 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-2">
            <i data-lucide="check-circle-2" class="w-5 h-5"></i>
            {{ session('message') }}
        </div>
    @endif

    <x-card>
        <!-- Filters -->
        <div class="flex flex-col md:flex-row md:items-end gap-4 mb-6">
            <div class="flex-1">
                <x-input name="search" wire:model.live.debounce.300ms="search" icon="search" placeholder="Cari NIK, Nama, atau Email..." />
            </div>
            <div class="w-full md:w-48 mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                <select wire:model.live="status" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm text-slate-900">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Nonaktif</option>
                    <option value="resigned">Resign</option>
                    <option value="terminated">PHK</option>
                </select>
            </div>
            <div class="w-full md:w-64 mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Divisi</label>
                <select wire:model.live="division_id" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm text-slate-900">
                    <option value="">Semua Divisi</option>
                    @foreach($divisions as $div)
                        <option value="{{ $div->id }}">{{ $div->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @if($employees->count() > 0)
            <x-table>
                <x-slot:header>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Karyawan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jabatan & Divisi</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tgl Masuk</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                </x-slot:header>

                @foreach($employees as $emp)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <x-avatar name="{{ $emp->full_name }}" size="md" color="slate" />
                                <div>
                                    <p class="font-medium text-slate-900">{{ $emp->full_name }}</p>
                                    <p class="text-sm text-slate-500">{{ $emp->nik }} &middot; {{ $emp->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <p class="text-sm text-slate-900">{{ $emp->position->name ?? '-' }}</p>
                            <p class="text-sm text-slate-500">{{ $emp->division->name ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            {{ $emp->join_date->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($emp->status === 'active')
                                <x-badge color="emerald">Aktif</x-badge>
                            @elseif($emp->status === 'resigned')
                                <x-badge color="amber">Resign</x-badge>
                            @else
                                <x-badge color="rose">{{ ucfirst($emp->status) }}</x-badge>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end gap-2">
                                <button class="p-1.5 text-slate-400 hover:text-primary-600 rounded-lg hover:bg-slate-100 transition-colors" title="Edit">
                                    <i data-lucide="edit" class="w-4 h-4"></i>
                                </button>
                                <button wire:click="delete({{ $emp->id }})" wire:confirm="Yakin ingin menghapus karyawan ini?" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
                
                <x-slot:pagination>
                    {{ $employees->links() }}
                </x-slot:pagination>
            </x-table>
        @else
            <x-empty-state 
                title="Tidak Ada Karyawan" 
                description="Belum ada data karyawan yang ditemukan dengan kriteria pencarian saat ini." 
                icon="users" 
            />
        @endif
    </x-card>

    <!-- Modal Tambah Karyawan -->
    <x-modal name="add-employee" title="Tambah Karyawan Baru">
        <form class="space-y-4" wire:submit="save">
            <div>
                <x-input name="nik" wire:model="nik" label="NIK" placeholder="Masukkan NIK Karyawan" required />
                @error('nik') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <x-input name="full_name" wire:model="full_name" label="Nama Lengkap" placeholder="Masukkan Nama Lengkap" required />
                @error('full_name') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <x-input name="email" wire:model="email" label="Email" type="email" placeholder="email@antrihr.co.id" required />
                @error('email') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                <p class="text-xs text-slate-500 mt-1"><i data-lucide="info" class="w-3 h-3 inline"></i> Password otomatis diatur menjadi: <strong>password</strong></p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Hak Akses (Role)</label>
                <select wire:model="role" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm text-slate-900">
                    <option value="employee">Pegawai Biasa (Employee)</option>
                    <option value="manager">Manajer (Manager)</option>
                    <option value="hr_manager">Admin HR (HR Manager)</option>
                    <option value="super_admin">Super Admin</option>
                </select>
                @error('role') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>
            
            <x-slot:footer>
                <x-button variant="ghost" type="button" x-data @click="$dispatch('close-modal', 'add-employee')">Batal</x-button>
                <x-button variant="primary" type="button" wire:click="save">
                    <span wire:loading.remove wire:target="save">Simpan Data</span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </x-button>
            </x-slot:footer>
        </form>
    </x-modal>
</div>
