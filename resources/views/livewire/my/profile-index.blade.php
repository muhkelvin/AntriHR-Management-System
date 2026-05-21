<div>
    <x-page-header title="Profil Saya" :breadcrumbs="['Dashboard' => route('dashboard'), 'Profil' => null]" />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Sidebar Profile -->
        <div class="lg:col-span-1">
            <x-card class="text-center">
                <div class="flex justify-center mt-4 mb-4">
                    <x-avatar name="{{ $user->name }}" size="xl" />
                </div>
                <h2 class="text-xl font-bold text-slate-900">{{ $user->employee->full_name ?? $user->name }}</h2>
                <p class="text-slate-500 mt-1">{{ $user->employee->position->name ?? 'Administrator' }}</p>
                <div class="mt-4 flex justify-center">
                    <x-badge color="indigo">{{ ucfirst($user->role) }}</x-badge>
                </div>
                
                <div class="mt-8 border-t border-slate-100 pt-6">
                    <div class="flex items-center gap-3 text-sm text-slate-600 mb-3 text-left px-4">
                        <i data-lucide="mail" class="w-4 h-4 text-slate-400"></i>
                        <span class="truncate">{{ $user->email }}</span>
                    </div>
                    @if($user->employee)
                        <div class="flex items-center gap-3 text-sm text-slate-600 mb-3 text-left px-4">
                            <i data-lucide="phone" class="w-4 h-4 text-slate-400"></i>
                            <span>{{ $user->employee->phone ?? '-' }}</span>
                        </div>
                        <div class="flex items-center gap-3 text-sm text-slate-600 text-left px-4">
                            <i data-lucide="map-pin" class="w-4 h-4 text-slate-400"></i>
                            <span class="truncate">{{ $user->employee->address ?? '-' }}</span>
                        </div>
                    @endif
                </div>
            </x-card>
        </div>

        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <x-card>
                <x-slot:header>
                    <h3 class="text-base font-semibold text-slate-800">Informasi Ketenagakerjaan</h3>
                </x-slot:header>
                
                @if($user->employee)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">NIK Karyawan</p>
                            <p class="mt-1 text-sm font-medium text-slate-900">{{ $user->employee->nik }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Divisi</p>
                            <p class="mt-1 text-sm font-medium text-slate-900">{{ $user->employee->division->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tanggal Masuk (Join Date)</p>
                            <p class="mt-1 text-sm font-medium text-slate-900">{{ \Carbon\Carbon::parse($user->employee->join_date)->format('d F Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Status Pekerjaan</p>
                            <div class="mt-1">
                                <x-badge color="emerald">{{ ucfirst($user->employee->status) }}</x-badge>
                            </div>
                        </div>
                    </div>
                @else
                    <p class="text-sm text-slate-500">Akun ini tidak tertaut dengan data Master Karyawan.</p>
                @endif
            </x-card>

            <x-card>
                <x-slot:header>
                    <h3 class="text-base font-semibold text-slate-800">Pengaturan Akun</h3>
                </x-slot:header>
                
                <form onsubmit="event.preventDefault(); alert('Demonstrasi: Password berhasil diperbarui.')" class="space-y-4 max-w-sm">
                    <x-input name="current_password" type="password" label="Password Saat Ini" required />
                    <x-input name="new_password" type="password" label="Password Baru" required />
                    <x-input name="confirm_password" type="password" label="Konfirmasi Password Baru" required />
                    
                    <div class="pt-2">
                        <x-button variant="primary" type="submit">Ubah Password</x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</div>
