<div>
    @if(in_array(auth()->user()->role, ['super_admin', 'hr_manager', 'manager']))
        <!-- Admin / Manager Dashboard -->
        <x-page-header title="Dashboard Overview" :breadcrumbs="['Dashboard' => null]">
            <x-slot:actions>
                <x-button variant="secondary" icon="download" onclick="alert('Fitur Download Report sedang dalam pengembangan.')">Download Report</x-button>
                <x-button variant="primary" icon="plus" onclick="window.location.href='{{ route('admin.employees.index') }}'">Add Employee</x-button>
            </x-slot:actions>
        </x-page-header>

        <!-- Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <x-stat-card title="Total Karyawan Aktif" value="{{ $totalEmployees }}" icon="users" color="primary" trend="+2.5%" :trendUp="true" />
            <x-stat-card title="Kehadiran Hari Ini" value="{{ $todayAttendance }}" icon="user-check" color="success" trend="{{ $totalEmployees > 0 ? round(($todayAttendance/$totalEmployees)*100) : 0 }}%" :trendUp="true" />
            <x-stat-card title="Cuti / Izin" value="{{ $onLeave }}" icon="calendar-off" color="warning" />
            <x-stat-card title="Kontrak Hampir Habis" value="{{ $contractsExpiring }}" icon="alert-circle" color="danger" trend="30 Hari Kedepan" :trendUp="false" />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Chart Section -->
            <div class="lg:col-span-2">
                <x-card>
                    <x-slot:header>
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-semibold text-slate-800">Trend Kehadiran (7 Hari)</h3>
                            <x-button variant="ghost" size="sm" icon="more-horizontal"></x-button>
                        </div>
                    </x-slot:header>
                    <div class="h-72 w-full relative">
                        <canvas id="attendanceChart"></canvas>
                    </div>
                </x-card>
            </div>

            <!-- Recent Activities -->
            <div>
                <x-card>
                    <x-slot:header>
                        <h3 class="text-base font-semibold text-slate-800">Aktivitas Terakhir</h3>
                    </x-slot:header>
                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <div class="relative flex-shrink-0">
                                <span class="absolute top-8 left-1/2 -ml-px h-full w-px bg-slate-200"></span>
                                <div class="h-8 w-8 rounded-full bg-indigo-50 flex items-center justify-center ring-4 ring-white">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-indigo-600"></i>
                                </div>
                            </div>
                            <div class="pb-1 text-sm">
                                <p class="text-slate-900 font-medium">Budi Manager menyetujui cuti Siti HR</p>
                                <p class="text-slate-500 mt-1">1 jam yang lalu</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="relative flex-shrink-0">
                                <span class="absolute top-8 left-1/2 -ml-px h-full w-px bg-slate-200"></span>
                                <div class="h-8 w-8 rounded-full bg-rose-50 flex items-center justify-center ring-4 ring-white">
                                    <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600"></i>
                                </div>
                            </div>
                            <div class="pb-1 text-sm">
                                <p class="text-slate-900 font-medium">Kontrak Employee 1 akan habis</p>
                                <p class="text-slate-500 mt-1">2 jam yang lalu</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="relative flex-shrink-0">
                                <div class="h-8 w-8 rounded-full bg-emerald-50 flex items-center justify-center ring-4 ring-white">
                                    <i data-lucide="banknote" class="w-4 h-4 text-emerald-600"></i>
                                </div>
                            </div>
                            <div class="pb-1 text-sm">
                                <p class="text-slate-900 font-medium">Payroll bulan ini difinalisasi</p>
                                <p class="text-slate-500 mt-1">1 hari yang lalu</p>
                            </div>
                        </div>
                    </div>
                </x-card>
            </div>
        </div>

        <script>
            document.addEventListener('livewire:initialized', () => {
                const ctx = document.getElementById('attendanceChart');
                if(ctx) {
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                            datasets: [{
                                label: 'Kehadiran (%)',
                                data: {{ json_encode($attendanceChartData) }},
                                borderColor: '#4f46e5',
                                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                                borderWidth: 2,
                                fill: true,
                                tension: 0.4,
                                pointBackgroundColor: '#ffffff',
                                pointBorderColor: '#4f46e5',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: { backgroundColor: '#1e293b', padding: 12, titleFont: { family: 'Inter', size: 13 }, bodyFont: { family: 'Inter', size: 13 } }
                            },
                            scales: {
                                y: { beginAtZero: false, min: 80, max: 100, grid: { color: '#f1f5f9', drawBorder: false }, ticks: { font: { family: 'Inter' }, color: '#64748b' } },
                                x: { grid: { display: false, drawBorder: false }, ticks: { font: { family: 'Inter' }, color: '#64748b' } }
                            }
                        }
                    });
                }
            });
        </script>

    @else
        <!-- Employee Dashboard -->
        <div class="mb-8 p-6 bg-gradient-to-br from-indigo-600 to-primary-700 rounded-xl shadow-lg text-white flex flex-col md:flex-row items-center justify-between relative overflow-hidden">
            <i data-lucide="sun" class="absolute -right-4 -bottom-4 w-40 h-40 opacity-10"></i>
            <div class="relative z-10 mb-4 md:mb-0">
                <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-xs font-semibold tracking-wider uppercase mb-3">
                    Portal Karyawan
                </span>
                <h2 class="text-3xl font-bold">Halo, {{ auth()->user()->name }}!</h2>
                <p class="text-primary-100 mt-1">Selamat datang kembali di AntriHR. Semoga harimu menyenangkan!</p>
            </div>
            <div class="relative z-10 flex gap-3">
                <x-button variant="ghost" class="text-white hover:bg-white/10 border border-white/20" onclick="window.location.href='{{ route('my.profile') }}'">
                    Lihat Profil
                </x-button>
                <x-button variant="primary" class="bg-white text-indigo-600 hover:bg-slate-50 border-none" onclick="window.location.href='{{ route('my.attendance') }}'">
                    <i data-lucide="clock" class="w-4 h-4 mr-2"></i> Absen Sekarang
                </x-button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <x-stat-card title="Pengajuan Cuti (Menunggu)" value="0" icon="calendar" color="warning" />
            <x-stat-card title="Sisa Cuti Tahunan" value="12 Hari" icon="calendar-check" color="success" />
            <x-stat-card title="Total Jam Kerja (Bulan Ini)" value="0 Jam" icon="briefcase" color="primary" />
        </div>

        <x-card>
            <x-slot:header>
                <h3 class="text-base font-semibold text-slate-800">Pengumuman Perusahaan</h3>
            </x-slot:header>
            <x-empty-state title="Belum Ada Pengumuman" description="Tidak ada informasi terbaru dari HRD saat ini." icon="bell" />
        </x-card>
    @endif
</div>
