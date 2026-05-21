<div>
    <x-page-header title="Persetujuan Cuti Tim" :breadcrumbs="['Dashboard' => route('dashboard'), 'Approval Cuti' => null]" />

    <x-card>
        <x-slot:header>
            <div class="flex items-center gap-2">
                <h3 class="text-base font-semibold text-slate-800">Menunggu Persetujuan</h3>
                @if(isset($requests) && $requests->count() > 0)
                    <span class="bg-rose-100 text-rose-700 py-0.5 px-2 rounded-full text-xs font-bold">{{ $requests->count() }} Baru</span>
                @endif
            </div>
        </x-slot:header>

        @if(isset($requests) && $requests->count() > 0)
            <div class="space-y-4">
                @foreach($requests as $req)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 rounded-xl border border-slate-200 bg-white hover:border-slate-300 transition-colors gap-4">
                        <div class="flex items-start gap-4">
                            <x-avatar name="{{ $req->employee->full_name }}" size="lg" />
                            <div>
                                <h4 class="font-bold text-slate-900">{{ $req->employee->full_name }}</h4>
                                <div class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-slate-500">
                                    <span class="flex items-center gap-1.5"><i data-lucide="tag" class="w-4 h-4"></i> {{ $req->leaveType->name ?? 'Cuti Tahunan' }}</span>
                                    <span class="flex items-center gap-1.5"><i data-lucide="calendar" class="w-4 h-4"></i> {{ \Carbon\Carbon::parse($req->start_date)->format('d M') }} s.d {{ \Carbon\Carbon::parse($req->end_date)->format('d M Y') }}</span>
                                </div>
                                @if($req->reason)
                                    <p class="mt-2 text-sm text-slate-600 bg-slate-50 p-2 rounded-lg border border-slate-100 italic">"{{ $req->reason }}"</p>
                                @endif
                            </div>
                        </div>
                        
                        <div class="flex sm:flex-col gap-2 shrink-0">
                            <x-button variant="success" size="sm" icon="check-circle" wire:click="approve({{ $req->id }})">Setujui</x-button>
                            <x-button variant="danger" size="sm" icon="x-circle" wire:click="reject({{ $req->id }})" wire:confirm="Yakin ingin menolak cuti ini?">Tolak</x-button>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-4">
                {{ $requests->links() }}
            </div>
        @else
            <x-empty-state 
                title="Bagus! Tidak Ada Antrean" 
                description="Semua pengajuan cuti tim Anda sudah direspon. Anda bisa rileks sekarang." 
                icon="check-square" 
            />
        @endif
    </x-card>
</div>
