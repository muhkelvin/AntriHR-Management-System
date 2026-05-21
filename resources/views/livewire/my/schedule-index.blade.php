<div>
    <x-page-header title="Jadwal Shift Pribadi" :breadcrumbs="['Dashboard' => route('dashboard'), 'Jadwal Saya' => null]" />

    <x-card>
        <x-slot:header>
            <h3 class="text-base font-semibold text-slate-800">Jadwal Minggu Ini & Kedepan</h3>
        </x-slot:header>

        @if($schedules->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($schedules as $schedule)
                    <div class="bg-white border {{ \Carbon\Carbon::parse($schedule->date)->isToday() ? 'border-primary-500 ring-1 ring-primary-500' : 'border-slate-200' }} rounded-xl p-5 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
                        @if(\Carbon\Carbon::parse($schedule->date)->isToday())
                            <div class="absolute top-0 right-0 bg-primary-500 text-white text-[10px] font-bold uppercase px-2 py-1 rounded-bl-lg">
                                HARI INI
                            </div>
                        @endif
                        
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-12 h-12 rounded-lg bg-indigo-50 flex flex-col items-center justify-center text-indigo-700">
                                <span class="text-xs font-bold uppercase">{{ \Carbon\Carbon::parse($schedule->date)->translatedFormat('M') }}</span>
                                <span class="text-lg font-black leading-none">{{ \Carbon\Carbon::parse($schedule->date)->format('d') }}</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">{{ \Carbon\Carbon::parse($schedule->date)->translatedFormat('l') }}</h4>
                                <p class="text-sm text-slate-500">{{ $schedule->shift->name ?? 'Shift Default' }}</p>
                            </div>
                        </div>
                        
                        <div class="bg-slate-50 rounded-lg p-3 grid grid-cols-2 gap-2 text-sm">
                            <div>
                                <span class="text-slate-400 text-xs block">Jam Masuk</span>
                                <span class="font-semibold text-slate-700">{{ $schedule->shift ? \Carbon\Carbon::parse($schedule->shift->start_time)->format('H:i') : '--:--' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 text-xs block">Jam Pulang</span>
                                <span class="font-semibold text-slate-700">{{ $schedule->shift ? \Carbon\Carbon::parse($schedule->shift->end_time)->format('H:i') : '--:--' }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state title="Belum Ada Jadwal" description="Jadwal shift Anda belum diatur oleh HRD atau Manajer." icon="calendar" />
        @endif
    </x-card>
</div>
