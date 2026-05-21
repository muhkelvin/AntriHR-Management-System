<div>
    <x-page-header title="Pengajuan Cuti" :breadcrumbs="['Dashboard' => route('dashboard'), 'Cuti Saya' => null]">
        <x-slot:actions>
            <x-button variant="primary" icon="calendar-plus" x-data @click="$dispatch('open-modal', 'add-leave')">Buat Pengajuan</x-button>
        </x-slot:actions>
    </x-page-header>

    <!-- Quota Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-indigo-600 rounded-xl p-6 text-white shadow-lg shadow-indigo-600/20 relative overflow-hidden">
            <div class="relative z-10">
                <h3 class="text-indigo-100 text-sm font-medium">Sisa Cuti Tahunan</h3>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-4xl font-bold">12</span>
                    <span class="text-indigo-200">Hari</span>
                </div>
            </div>
            <i data-lucide="sun" class="absolute -bottom-4 -right-4 w-32 h-32 text-indigo-500 opacity-50"></i>
        </div>
        
        <x-stat-card title="Cuti Diambil (Tahun Ini)" value="0 Hari" icon="calendar-check" color="success" />
        <x-stat-card title="Menunggu Approval" value="0" icon="clock" color="warning" />
    </div>

    <x-card>
        <x-slot:header>
            <h3 class="text-base font-semibold text-slate-800">Riwayat Pengajuan</h3>
        </x-slot:header>

        <div class="mb-4 w-48">
            <select wire:model.live="status" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 sm:text-sm">
                <option value="">Semua Status</option>
                <option value="pending">Menunggu</option>
                <option value="approved">Disetujui</option>
                <option value="rejected">Ditolak</option>
            </select>
        </div>

        @if(isset($requests) && $requests->count() > 0)
            <x-table>
                <x-slot:header>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal Pengajuan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tipe Cuti</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Periode</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                </x-slot:header>

                @foreach($requests as $req)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ $req->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-medium text-slate-900">{{ $req->leaveType->name ?? 'Cuti' }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            {{ \Carbon\Carbon::parse($req->start_date)->format('d M') }} - {{ \Carbon\Carbon::parse($req->end_date)->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($req->status === 'pending') <x-badge color="warning">Menunggu</x-badge>
                            @elseif($req->status === 'approved') <x-badge color="success">Disetujui</x-badge>
                            @else <x-badge color="danger">Ditolak</x-badge> @endif
                        </td>
                    </tr>
                @endforeach
                <x-slot:pagination>{{ $requests->links() }}</x-slot:pagination>
            </x-table>
        @else
            <x-empty-state title="Belum Ada Pengajuan" description="Anda belum memiliki riwayat pengajuan cuti sama sekali." icon="calendar" />
        @endif
    </x-card>

    <x-modal name="add-leave" title="Buat Pengajuan Cuti">
        <form class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tipe Cuti</label>
                <select wire:model="leave_type_id" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 sm:text-sm">
                    <option value="">Pilih Tipe Cuti...</option>
                    @foreach($leaveTypes ?? [] as $type)
                        <option value="{{ $type->id }}">{{ $type->name }} (Maks: {{ $type->max_days }} hari)</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <x-input name="start_date" wire:model="start_date" type="date" label="Tanggal Mulai" required />
                <x-input name="end_date" wire:model="end_date" type="date" label="Tanggal Selesai" required />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Keterangan / Alasan</label>
                <textarea rows="3" wire:model="reason" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 sm:text-sm"></textarea>
            </div>
            
            <x-slot:footer>
                <x-button variant="ghost" type="button" x-data @click="$dispatch('close-modal', 'add-leave')">Batal</x-button>
                <x-button variant="primary" type="button" wire:click="save">
                    <span wire:loading.remove wire:target="save">Kirim Pengajuan</span>
                    <span wire:loading wire:target="save">Mengirim...</span>
                </x-button>
            </x-slot:footer>
        </form>
    </x-modal>
</div>
