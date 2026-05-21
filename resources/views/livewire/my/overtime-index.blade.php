<div>
    <x-page-header title="Pengajuan Lembur" :breadcrumbs="['Dashboard' => route('dashboard'), 'Pengajuan Lembur' => null]">
        <x-slot:actions>
            <x-button variant="primary" icon="plus" x-data @click="$dispatch('open-modal', 'request-overtime')">Ajukan Lembur</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-card>
        <x-slot:header>
            <h3 class="text-base font-semibold text-slate-800">Riwayat Pengajuan Lembur</h3>
        </x-slot:header>

        @if(isset($overtimes) && $overtimes->count() > 0)
            <x-table>
                <x-slot:header>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jam</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Jam</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Alasan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                </x-slot:header>

                @foreach($overtimes as $ot)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-medium text-slate-900">{{ \Carbon\Carbon::parse($ot->date)->format('d M Y') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            {{ \Carbon\Carbon::parse($ot->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($ot->end_time)->format('H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-700">
                            {{ $ot->total_hours }} Jam
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600 max-w-xs truncate">
                            {{ $ot->reason }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($ot->status === 'approved')
                                <x-badge color="emerald">Disetujui</x-badge>
                            @elseif($ot->status === 'rejected')
                                <x-badge color="rose">Ditolak</x-badge>
                            @else
                                <x-badge color="amber">Menunggu</x-badge>
                            @endif
                        </td>
                    </tr>
                @endforeach
                <x-slot:pagination>{{ $overtimes->links() }}</x-slot:pagination>
            </x-table>
        @else
            <x-empty-state title="Tidak Ada Pengajuan Lembur" description="Anda belum pernah mengajukan lembur." icon="clock" />
        @endif
    </x-card>

    <x-modal name="request-overtime" title="Form Pengajuan Lembur">
        <form id="overtime-form" class="space-y-4" wire:submit.prevent="submitOvertime">
            <x-input name="date" wire:model="date" type="date" label="Tanggal Lembur" required />
            <div class="grid grid-cols-2 gap-4">
                <x-input name="start_time" wire:model="start_time" type="time" label="Mulai Lembur" required />
                <x-input name="end_time" wire:model="end_time" type="time" label="Selesai Lembur" required />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Alasan / Pekerjaan yang dilakukan</label>
                <textarea wire:model="reason" rows="3" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 sm:text-sm" required></textarea>
            </div>
            <x-slot:footer>
                <x-button variant="ghost" type="button" x-data @click="$dispatch('close-modal', 'request-overtime')">Batal</x-button>
                <x-button variant="primary" type="submit" form="overtime-form">Ajukan Lembur</x-button>
            </x-slot:footer>
        </form>
    </x-modal>
</div>
