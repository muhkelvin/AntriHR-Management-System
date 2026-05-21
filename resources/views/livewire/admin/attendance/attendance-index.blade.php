<div>
    <x-page-header title="Dashboard Kehadiran" :breadcrumbs="['Dashboard' => route('dashboard'), 'Kehadiran' => null]">
        <x-slot:actions>
            <x-button variant="secondary" icon="printer" onclick="window.location.href='{{ route('admin.attendance.recap') }}'">Cetak Rekap</x-button>
            <x-button variant="primary" icon="download" onclick="alert('Modul Export Excel (Maatwebsite) akan segera dikembangkan di fase berikutnya.')">Export Excel</x-button>
        </x-slot:actions>
    </x-page-header>

    <!-- Filter Bar -->
    <div class="mb-6 flex items-center justify-between bg-white p-4 rounded-xl shadow-sm border border-slate-200">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-primary-50 text-primary-600 rounded-lg">
                <i data-lucide="calendar" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-500">Menampilkan Data Tanggal</p>
                <input type="date" wire:model.live="date" class="border-none p-0 focus:ring-0 text-slate-900 font-semibold bg-transparent">
            </div>
        </div>
        
        <div class="flex gap-4">
            <div class="text-right">
                <p class="text-xs text-slate-500 uppercase font-semibold tracking-wider">Hadir</p>
                <p class="text-xl font-bold text-emerald-600">{{ $totalPresent }}</p>
            </div>
            <div class="w-px bg-slate-200 h-10"></div>
            <div class="text-right">
                <p class="text-xs text-slate-500 uppercase font-semibold tracking-wider">Terlambat</p>
                <p class="text-xl font-bold text-amber-500">{{ $totalLate }}</p>
            </div>
            <div class="w-px bg-slate-200 h-10"></div>
            <div class="text-right">
                <p class="text-xs text-slate-500 uppercase font-semibold tracking-wider">Absen (Alpha)</p>
                <p class="text-xl font-bold text-rose-500">{{ $totalAbsent }}</p>
            </div>
        </div>
    </div>

    <x-card>
        <x-slot:header>
            <h3 class="text-base font-semibold text-slate-800">Log Kehadiran Karyawan</h3>
        </x-slot:header>

        @if($attendances->count() > 0)
            <x-table>
                <x-slot:header>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Karyawan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Clock In</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Clock Out</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jam Kerja</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                </x-slot:header>

                @foreach($attendances as $att)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <x-avatar name="{{ $att->employee->full_name }}" size="sm" color="slate" />
                                <div>
                                    <p class="font-medium text-slate-900">{{ $att->employee->full_name }}</p>
                                    <p class="text-xs text-slate-500">{{ $att->employee->division->name ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($att->clock_in_time)
                                <div class="flex items-center gap-1.5 text-slate-900 font-medium">
                                    <i data-lucide="log-in" class="w-4 h-4 text-emerald-500"></i>
                                    {{ \Carbon\Carbon::parse($att->clock_in_time)->format('H:i') }}
                                </div>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($att->clock_out_time)
                                <div class="flex items-center gap-1.5 text-slate-900 font-medium">
                                    <i data-lucide="log-out" class="w-4 h-4 text-rose-500"></i>
                                    {{ \Carbon\Carbon::parse($att->clock_out_time)->format('H:i') }}
                                </div>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-700 font-medium">
                            @if($att->clock_in_time && $att->clock_out_time)
                                @php
                                    $in = \Carbon\Carbon::parse($att->clock_in_time);
                                    $out = \Carbon\Carbon::parse($att->clock_out_time);
                                    $diff = $in->diff($out);
                                @endphp
                                {{ $diff->h }}j {{ $diff->i }}m
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($att->status === 'present')
                                <x-badge color="emerald">Hadir</x-badge>
                            @elseif($att->status === 'late')
                                <x-badge color="amber">Terlambat</x-badge>
                            @else
                                <x-badge color="rose">Absen</x-badge>
                            @endif
                        </td>
                    </tr>
                @endforeach
                <x-slot:pagination>{{ $attendances->links() }}</x-slot:pagination>
            </x-table>
        @else
            <x-empty-state 
                title="Tidak Ada Data Kehadiran" 
                description="Belum ada satupun data karyawan yang melakukan absensi pada tanggal yang Anda pilih." 
                icon="clock" 
            />
        @endif
    </x-card>
</div>
