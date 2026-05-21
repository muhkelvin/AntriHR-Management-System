<div>
    <x-page-header title="Kehadiran Tim (Hari Ini)" :breadcrumbs="['Dashboard' => route('dashboard'), 'Kehadiran Tim' => null]" />

    <x-card>
        <x-slot:header>
            <h3 class="text-base font-semibold text-slate-800">Status Kehadiran Hari Ini: {{ \Carbon\Carbon::today()->format('d F Y') }}</h3>
        </x-slot:header>

        @if($team->count() > 0)
            <x-table>
                <x-slot:header>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Karyawan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jabatan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jam Masuk</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jam Keluar</th>
                </x-slot:header>

                @foreach($team as $member)
                    @php $att = $attendances->get($member->id); @endphp
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <x-avatar name="{{ $member->full_name }}" size="sm" />
                                <span class="font-medium text-slate-900">{{ $member->full_name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            {{ $member->position->name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($att && $att->status === 'present')
                                <x-badge color="emerald">Hadir</x-badge>
                            @elseif($att && $att->status === 'late')
                                <x-badge color="amber">Terlambat</x-badge>
                            @elseif($att && $att->status === 'absent')
                                <x-badge color="rose">Absen</x-badge>
                            @else
                                <x-badge color="slate">Belum Ada Data</x-badge>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold {{ $att && $att->clock_in ? 'text-slate-800' : 'text-slate-400' }}">
                            {{ $att && $att->clock_in ? \Carbon\Carbon::parse($att->clock_in)->format('H:i') : '--:--' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold {{ $att && $att->clock_out ? 'text-slate-800' : 'text-slate-400' }}">
                            {{ $att && $att->clock_out ? \Carbon\Carbon::parse($att->clock_out)->format('H:i') : '--:--' }}
                        </td>
                    </tr>
                @endforeach
            </x-table>
        @else
            <x-empty-state title="Tim Kosong" description="Anda tidak memiliki anggota tim." icon="users" />
        @endif
    </x-card>
</div>
