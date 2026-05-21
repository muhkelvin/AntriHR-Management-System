<div>
    <x-page-header title="Daftar Anggota Tim" :breadcrumbs="['Dashboard' => route('dashboard'), 'Tim Saya' => null]">
        <x-slot:actions>
            <x-button variant="secondary" icon="message-circle" x-data @click="$dispatch('open-modal', 'send-announcement')">Pengumuman Tim</x-button>
        </x-slot:actions>
    </x-page-header>

    @if(isset($team) && $team->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($team as $member)
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-md transition-shadow group">
                    <div class="h-24 bg-slate-100 flex items-end justify-center pb-4 relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-primary-500/10 to-primary-600/10"></div>
                        <div class="absolute -bottom-10">
                            <x-avatar name="{{ $member->full_name }}" size="xl" />
                        </div>
                    </div>
                    
                    <div class="pt-14 pb-5 px-5 text-center">
                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-primary-600 transition-colors">{{ $member->full_name }}</h3>
                        <p class="text-sm text-slate-500 mt-1">{{ $member->position->name ?? 'Staff' }}</p>
                        
                        <div class="mt-4 flex flex-wrap justify-center gap-2">
                            @if($member->status === 'active')
                                <x-badge color="emerald">Aktif</x-badge>
                            @else
                                <x-badge color="rose">{{ ucfirst($member->status) }}</x-badge>
                            @endif
                            <x-badge color="slate">NIK: {{ $member->nik }}</x-badge>
                        </div>
                        
                        <div class="mt-6 pt-5 border-t border-slate-100 flex justify-between">
                            <button class="flex items-center gap-2 text-sm text-slate-500 hover:text-primary-600 transition-colors">
                                <i data-lucide="bar-chart-2" class="w-4 h-4"></i> KPI
                            </button>
                            <button class="flex items-center gap-2 text-sm text-slate-500 hover:text-primary-600 transition-colors">
                                <i data-lucide="clock" class="w-4 h-4"></i> Absen
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <x-card>
            <x-empty-state 
                title="Tim Anda Kosong" 
                description="Sistem belum mendeteksi adanya karyawan lain yang berada di bawah divisi Anda." 
                icon="users" 
            />
        </x-card>
    @endif

    <!-- Modal Pengumuman -->
    <x-modal name="send-announcement" title="Kirim Pengumuman Tim">
        <form id="announcement-form" class="space-y-4" wire:submit.prevent="sendAnnouncement">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul Pengumuman</label>
                <input type="text" wire:model="announcement_title" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 sm:text-sm" placeholder="Contoh: Rapat Koordinasi Mingguan" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Pesan / Instruksi</label>
                <textarea rows="4" wire:model="announcement_message" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 sm:text-sm" placeholder="Ketikkan pesan untuk tim Anda di sini..." required></textarea>
            </div>
            
            <div class="bg-indigo-50 p-4 rounded-lg flex gap-3 text-indigo-700 text-sm mt-2 border border-indigo-100">
                <i data-lucide="bell-ring" class="w-5 h-5 flex-shrink-0"></i>
                <p>Pengumuman ini akan disebarkan (*broadcast*) ke halaman dasbor seluruh anggota tim Anda.</p>
            </div>

            <x-slot:footer>
                <x-button variant="ghost" type="button" x-data @click="$dispatch('close-modal', 'send-announcement')">Batal</x-button>
                <x-button variant="primary" type="submit" form="announcement-form">
                    <span wire:loading.remove wire:target="sendAnnouncement">Kirim Pengumuman</span>
                    <span wire:loading wire:target="sendAnnouncement">Mengirim...</span>
                </x-button>
            </x-slot:footer>
        </form>
    </x-modal>
</div>
