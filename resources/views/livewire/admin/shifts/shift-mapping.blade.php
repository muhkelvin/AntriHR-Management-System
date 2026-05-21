<div>
    <x-page-header title="Mapping Jadwal Karyawan" :breadcrumbs="['Dashboard' => route('dashboard'), 'Jadwal Shift' => route('admin.shifts.index'), 'Mapping' => null]">
        <x-slot:actions>
            <x-button variant="secondary" icon="arrow-left" onclick="window.history.back()">Kembali</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-card>
        <!-- Control Bar -->
        <div class="flex flex-col md:flex-row md:items-end gap-4 mb-6 bg-slate-50 p-4 rounded-xl border border-slate-100">
            <div class="w-full md:w-64">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Jadwal</label>
                <input type="date" wire:model.live="date" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 sm:text-sm text-slate-900 font-bold">
            </div>
            <div class="flex-1">
                <x-input name="search" wire:model.live.debounce.300ms="search" icon="search" placeholder="Cari nama karyawan..." />
            </div>
        </div>

        @if($employees->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 border border-slate-200 rounded-lg">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Karyawan</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Divisi</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Pengaturan Shift (Tgl: {{ \Carbon\Carbon::parse($date)->format('d M Y') }})</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi Cepat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach($employees as $emp)
                            @php
                                $schedule = $emp->schedules->first();
                            @endphp
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <x-avatar name="{{ $emp->full_name }}" size="sm" />
                                        <span class="font-bold text-slate-900">{{ $emp->full_name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                    {{ $emp->division->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($schedule && $schedule->is_dayoff)
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 text-sm font-bold border border-rose-100">
                                            Libur (Day Off)
                                        </span>
                                    @else
                                        <select 
                                            class="block w-full max-w-xs rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 sm:text-sm {{ $schedule ? 'bg-emerald-50 border-emerald-200 text-emerald-800 font-semibold' : '' }}"
                                            onchange="@this.updateShift({{ $emp->id }}, this.value)">
                                            <option value="">-- Belum Ditentukan --</option>
                                            @foreach($shifts as $shift)
                                                <option value="{{ $shift->id }}" {{ ($schedule?->shift_id == $shift->id) ? 'selected' : '' }}>
                                                    {{ $shift->name }} ({{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }})
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    @if(!$schedule || !$schedule->is_dayoff)
                                        <x-button variant="danger" size="sm" icon="power-off" wire:click="setDayOff({{ $emp->id }})">Set Libur</x-button>
                                    @else
                                        <x-button variant="ghost" size="sm" icon="rotate-ccw" wire:click="updateShift({{ $emp->id }}, null)">Batal Libur</x-button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-empty-state title="Data Kosong" description="Tidak ada karyawan yang sesuai dengan pencarian Anda." icon="users" />
        @endif
    </x-card>
</div>
