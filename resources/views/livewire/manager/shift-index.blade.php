<div>
    <x-page-header title="Jadwal Shift Tim" :breadcrumbs="['Dashboard' => route('dashboard'), 'Jadwal Shift Tim' => null]" />

    <x-card>
        <x-slot:header>
            <h3 class="text-base font-semibold text-slate-800">Daftar Jadwal Shift Mendatang</h3>
        </x-slot:header>

        @if($team->count() > 0)
            <x-table>
                <x-slot:header>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Karyawan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jabatan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jadwal 5 Hari Kedepan</th>
                </x-slot:header>

                @foreach($team as $member)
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
                        <td class="px-6 py-4">
                            @if($member->schedules->count() > 0)
                                <div class="flex flex-wrap gap-2">
                                    @foreach($member->schedules as $schedule)
                                        <div class="px-2.5 py-1.5 rounded-lg bg-indigo-50 border border-indigo-100 text-xs">
                                            <div class="font-semibold text-indigo-900">{{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }}</div>
                                            <div class="text-indigo-600">{{ $schedule->shift->name ?? 'Default Shift' }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-xs text-slate-400 italic">Belum ada jadwal tersusun.</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-table>
        @else
            <x-empty-state title="Tim Kosong" description="Anda tidak memiliki anggota tim." icon="users" />
        @endif
    </x-card>
</div>
