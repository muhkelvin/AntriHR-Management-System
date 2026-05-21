<div>
    <x-page-header title="Input Nilai KPI" :breadcrumbs="['Dashboard' => route('dashboard'), 'Input KPI' => null]">
        <x-slot:actions>
            <x-button variant="secondary" icon="info" onclick="alert('Panduan Penilaian KPI:\n\n1. Target Kinerja: Pencapaian OKR atau target kuantitatif.\n2. Kualitas Kerja: Ketelitian dan hasil kerja.\n3. Sikap & Kedisiplinan: Kehadiran dan kerjasama tim.\n\nSkala: 90-100 (Sangat Baik), 80-89 (Baik), 70-79 (Cukup), <70 (Kurang).')">Panduan Penilaian</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 mb-6 flex items-start gap-4">
        <i data-lucide="target" class="w-6 h-6 text-indigo-600 shrink-0 mt-0.5"></i>
        <div>
            <h4 class="font-bold text-indigo-900">Periode Aktif: Semester 1 - 2024</h4>
            <p class="text-sm text-indigo-700 mt-1">Batas akhir pengisian nilai adalah <strong>30 Juni 2024</strong>. Pastikan Anda telah mengevaluasi kinerja seluruh anggota tim Anda sebelum batas waktu tersebut.</p>
        </div>
    </div>

    <x-card>
        <x-slot:header>
            <h3 class="text-base font-semibold text-slate-800">Daftar Anggota Tim</h3>
        </x-slot:header>

        @if(isset($team) && $team->count() > 0)
            <x-table>
                <x-slot:header>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Karyawan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jabatan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status Penilaian</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                </x-slot:header>

                @foreach($team as $member)
                    <tr class="hover:bg-slate-50 transition-colors" wire:key="row-{{ $member->id }}">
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
                            <!-- Dummy condition, roughly half done -->
                            @if($loop->index % 2 == 0)
                                <x-badge color="warning">Belum Dinilai</x-badge>
                            @else
                                <x-badge color="success">Selesai (Skor: 88)</x-badge>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            @if($loop->index % 2 == 0)
                                <x-button variant="primary" size="sm" icon="pen-tool" x-data @click="$dispatch('open-modal', 'input-kpi-{{ $member->id }}')">Beri Nilai</x-button>
                            @else
                                <x-button variant="secondary" size="sm" icon="eye">Lihat</x-button>
                            @endif
                        </td>
                    </tr>

                    <!-- Modal Input KPI -->
                    <x-modal name="input-kpi-{{ $member->id }}" title="Form Penilaian: {{ $member->full_name }}">
                        <form id="kpi-form-{{ $member->id }}" class="space-y-4" wire:submit.prevent="saveKpi({{ $member->id }})">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Target Kinerja (Skala 1-100)</label>
                                <input type="number" wire:model="kpi_target.{{ $member->id }}" min="0" max="100" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 sm:text-sm" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Kualitas Kerja (Skala 1-100)</label>
                                <input type="number" wire:model="kpi_quality.{{ $member->id }}" min="0" max="100" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 sm:text-sm" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Sikap & Kedisiplinan (Skala 1-100)</label>
                                <input type="number" wire:model="kpi_attitude.{{ $member->id }}" min="0" max="100" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 sm:text-sm" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1.5">Catatan Khusus / Evaluasi Tambahan</label>
                                <textarea rows="3" wire:model="kpi_notes.{{ $member->id }}" class="block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 sm:text-sm"></textarea>
                            </div>
                            
                            <x-slot:footer>
                                <x-button variant="ghost" type="button" x-data @click="$dispatch('close-modal', 'input-kpi-{{ $member->id }}')">Batal</x-button>
                                <x-button variant="primary" type="submit" form="kpi-form-{{ $member->id }}">
                                    <span wire:loading.remove wire:target="saveKpi({{ $member->id }})">Simpan Penilaian</span>
                                    <span wire:loading wire:target="saveKpi({{ $member->id }})">Menyimpan...</span>
                                </x-button>
                            </x-slot:footer>
                        </form>
                    </x-modal>
                @endforeach
            </x-table>
        @else
            <x-empty-state title="Tim Anda Kosong" description="Tidak ada karyawan yang perlu dinilai di bawah divisi Anda saat ini." icon="users" />
        @endif
    </x-card>
</div>
