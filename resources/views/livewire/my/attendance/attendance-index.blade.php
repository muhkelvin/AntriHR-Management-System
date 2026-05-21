<div wire:poll.10000ms="updateCurrentTime">
    <x-page-header title="Kehadiran Saya" :breadcrumbs="['Dashboard' => route('dashboard'), 'Kehadiran' => null]" />

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Live Clock Card -->
        <div class="col-span-1 bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl p-6 text-white shadow-lg relative overflow-hidden flex flex-col items-center justify-center min-h-[200px]">
            <div class="relative z-10 text-center">
                <p class="text-slate-400 font-medium mb-1">{{ now()->translatedFormat('l, d F Y') }}</p>
                <h2 class="text-5xl font-bold tracking-wider tabular-nums text-white" wire:model.live="currentTime">
                    {{ now()->format('H:i') }}
                </h2>
                <p class="text-sm text-slate-300 mt-2">Waktu Server (WIB)</p>
            </div>
            <i data-lucide="clock-4" class="absolute -right-4 -bottom-4 w-32 h-32 text-slate-700 opacity-50"></i>
        </div>

        <!-- Action Card with Camera & GPS -->
        <div class="col-span-1 md:col-span-2 bg-white rounded-xl p-6 shadow-sm border border-slate-100 flex flex-col justify-center" 
             x-data="attendanceTracker()" x-init="initTracker()">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Verifikasi Kehadiran</h3>
            
            <div x-show="!isComplete" class="mb-4">
                <div class="relative w-full max-w-md mx-auto aspect-video bg-slate-900 rounded-lg overflow-hidden flex items-center justify-center">
                    <video x-ref="video" class="absolute inset-0 w-full h-full object-cover" autoplay playsinline x-show="isCameraReady"></video>
                    <div x-show="!isCameraReady && !errorMsg" class="text-white flex flex-col items-center">
                        <i data-lucide="camera" class="w-8 h-8 mb-2 animate-pulse"></i>
                        <span class="text-sm">Menyiapkan Kamera...</span>
                    </div>
                    <div x-show="errorMsg" class="text-rose-400 flex flex-col items-center px-4 text-center">
                        <i data-lucide="alert-circle" class="w-8 h-8 mb-2"></i>
                        <span class="text-sm" x-text="errorMsg"></span>
                    </div>
                    <canvas x-ref="canvas" class="hidden"></canvas>
                </div>
                <div class="mt-2 text-center text-xs text-slate-500">
                    <span x-show="locationReady" class="text-emerald-600 flex justify-center items-center gap-1"><i data-lucide="map-pin" class="w-3 h-3"></i> GPS Terdeteksi</span>
                    <span x-show="!locationReady && !errorMsg" class="text-amber-600 flex justify-center items-center gap-1"><i data-lucide="loader" class="w-3 h-3 animate-spin"></i> Mencari Lokasi GPS...</span>
                </div>
            </div>

            @if(!$todayAttendance)
                <div class="bg-blue-50 border border-blue-100 rounded-lg p-5 flex items-center justify-between">
                    <div>
                        <h4 class="font-semibold text-blue-900">Mulai Shift Anda</h4>
                        <p class="text-sm text-blue-700 mt-1">Pastikan wajah terlihat jelas.</p>
                    </div>
                    <button x-on:click="submitClockIn()" :disabled="!isReady" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors shadow-sm shadow-blue-200 flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i data-lucide="log-in" class="w-5 h-5"></i> Clock In Sekarang
                    </button>
                </div>
            @elseif($todayAttendance && !$todayAttendance->clock_out)
                <div class="bg-emerald-50 border border-emerald-100 rounded-lg p-5 flex items-center justify-between">
                    <div>
                        <h4 class="font-semibold text-emerald-900">Akhiri Shift Anda</h4>
                        <p class="text-sm text-emerald-700 mt-1">Clock In pada pukul <strong>{{ \Carbon\Carbon::parse($todayAttendance->clock_in)->format('H:i') }}</strong></p>
                    </div>
                    <button x-on:click="submitClockOut()" :disabled="!isReady" class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors shadow-sm shadow-emerald-200 flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i data-lucide="log-out" class="w-5 h-5"></i> Clock Out
                    </button>
                </div>
            @else
                <div class="bg-slate-50 border border-slate-200 rounded-lg p-5 text-center">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 mb-3">
                        <i data-lucide="check" class="w-6 h-6"></i>
                    </div>
                    <h4 class="font-semibold text-slate-900">Tugas Hari Ini Selesai!</h4>
                    <p class="text-sm text-slate-500 mt-1">Anda Clock In pukul {{ \Carbon\Carbon::parse($todayAttendance->clock_in)->format('H:i') }} dan Clock Out pukul {{ \Carbon\Carbon::parse($todayAttendance->clock_out)->format('H:i') }}.</p>
                </div>
                <script>
                    document.addEventListener('alpine:init', () => {
                        Alpine.data('attendanceTracker', () => ({
                            isComplete: true,
                            isReady: false,
                            initTracker() {}
                        }));
                    });
                </script>
            @endif
        </div>
    </div>

    <!-- History Table -->
    <x-card>
        <x-slot:header>
            <h3 class="text-base font-semibold text-slate-800">Riwayat Kehadiran Bulan Ini</h3>
        </x-slot:header>

        @if(isset($history) && $history->count() > 0)
            <x-table>
                <x-slot:header>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jam Masuk</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jam Pulang</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Jam</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                </x-slot:header>

                @foreach($history as $att)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-medium text-slate-900">{{ \Carbon\Carbon::parse($att->date)->format('d M Y') }}</span>
                            <span class="block text-xs text-slate-500">{{ \Carbon\Carbon::parse($att->date)->translatedFormat('l') }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-slate-600">
                            {{ $att->clock_in ? \Carbon\Carbon::parse($att->clock_in)->format('H:i') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-slate-600">
                            {{ $att->clock_out ? \Carbon\Carbon::parse($att->clock_out)->format('H:i') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-slate-600">
                            {{ $att->work_hours > 0 ? $att->work_hours . ' Jam' : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($att->status === 'present') <x-badge color="success">Tepat Waktu</x-badge>
                            @elseif($att->status === 'late') <x-badge color="warning">Terlambat ({{ $att->late_minutes }}m)</x-badge>
                            @elseif($att->status === 'absent') <x-badge color="danger">Mangkir</x-badge>
                            @else <x-badge color="slate">{{ ucfirst($att->status) }}</x-badge> @endif
                        </td>
                    </tr>
                @endforeach
                <x-slot:pagination>{{ $history->links() }}</x-slot:pagination>
            </x-table>
        @else
            <x-empty-state title="Belum Ada Riwayat" description="Anda belum mencatatkan kehadiran di sistem ini." icon="clock" />
        @endif
    </x-card>

    @if(!$todayAttendance || ($todayAttendance && !$todayAttendance->clock_out))
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('attendanceTracker', () => ({
                stream: null,
                isCameraReady: false,
                locationReady: false,
                lat: null,
                lng: null,
                errorMsg: '',
                isComplete: false,
                
                get isReady() {
                    return this.isCameraReady && this.locationReady;
                },

                initTracker() {
                    this.startCamera();
                    this.getLocation();
                },

                startCamera() {
                    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } })
                        .then(stream => {
                            this.$refs.video.srcObject = stream;
                            this.stream = stream;
                            this.isCameraReady = true;
                        })
                        .catch(err => {
                            this.errorMsg = 'Akses kamera ditolak atau kamera tidak ditemukan.';
                        });
                },

                getLocation() {
                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition(
                            position => {
                                this.lat = position.coords.latitude;
                                this.lng = position.coords.longitude;
                                this.locationReady = true;
                            },
                            error => {
                                this.errorMsg = 'Akses GPS ditolak. Aktifkan GPS untuk absen.';
                            }
                        );
                    } else {
                        this.errorMsg = 'Browser Anda tidak mendukung GPS.';
                    }
                },

                capturePhoto() {
                    const canvas = this.$refs.canvas;
                    const video = this.$refs.video;
                    canvas.width = video.videoWidth;
                    canvas.height = video.videoHeight;
                    canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
                    return canvas.toDataURL('image/jpeg', 0.8);
                },

                stopCamera() {
                    if (this.stream) {
                        this.stream.getTracks().forEach(track => track.stop());
                    }
                },

                submitClockIn() {
                    if (!this.isReady) return;
                    let photo = this.capturePhoto();
                    this.stopCamera();
                    @this.call('processClockIn', photo, this.lat, this.lng);
                },

                submitClockOut() {
                    if (!this.isReady) return;
                    let photo = this.capturePhoto();
                    this.stopCamera();
                    @this.call('processClockOut', photo, this.lat, this.lng);
                }
            }));
        });
    </script>
    @endif
</div>
