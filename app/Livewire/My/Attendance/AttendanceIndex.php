<?php

namespace App\Livewire\My\Attendance;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Layout('components.layouts.app')]
class AttendanceIndex extends Component
{
    use WithPagination;

    public $todayAttendance = null;
    public $currentTime = '';

    public function mount()
    {
        $this->updateCurrentTime();
        $this->loadTodayAttendance();
    }

    public function loadTodayAttendance()
    {
        $employeeId = auth()->user()->employee->id ?? null;
        if ($employeeId) {
            $this->todayAttendance = Attendance::where('employee_id', $employeeId)
                ->where('date', date('Y-m-d'))
                ->first();
        }
    }

    public function updateCurrentTime()
    {
        $this->currentTime = now()->format('H:i');
    }

    public function processClockIn($photoData, $lat, $lng)
    {
        $employeeId = auth()->user()->employee->id ?? null;
        if (!$employeeId) {
            $this->dispatch('notify', message: 'Error: Anda belum terdaftar sebagai karyawan.');
            return;
        }

        if ($this->todayAttendance) {
            $this->dispatch('notify', message: 'Anda sudah melakukan clock in hari ini.');
            return;
        }

        // Process base64 photo
        $photoPath = null;
        if (preg_match('/^data:image\/(\w+);base64,/', $photoData, $type)) {
            $photoData = substr($photoData, strpos($photoData, ',') + 1);
            $type = strtolower($type[1]); // jpg, png, gif
            if (in_array($type, ['jpg', 'jpeg', 'png', 'webp'])) {
                $photoData = base64_decode(str_replace(' ', '+', $photoData));
                $fileName = 'in_' . $employeeId . '_' . time() . '.' . $type;
                Storage::disk('public')->put('attendance/' . $fileName, $photoData);
                $photoPath = 'attendance/' . $fileName;
            }
        }

        // Check if late (Assuming 09:00 as threshold for simplicity)
        $isLate = now()->format('H:i:s') > '09:00:00';
        $status = $isLate ? 'late' : 'present';
        
        $lateMinutes = 0;
        if ($isLate) {
            $lateMinutes = now()->diffInMinutes(Carbon::createFromTime(9, 0, 0));
        }

        Attendance::create([
            'employee_id' => $employeeId,
            'date' => date('Y-m-d'),
            'clock_in' => now()->format('H:i:s'),
            'status' => $status,
            'late_minutes' => $lateMinutes,
            'clock_in_lat' => $lat,
            'clock_in_lng' => $lng,
            'clock_in_photo' => $photoPath,
        ]);

        $this->loadTodayAttendance();
        $this->dispatch('notify', message: 'Berhasil Clock In dengan data lokasi!');
    }

    public function processClockOut($photoData, $lat, $lng)
    {
        if (!$this->todayAttendance || $this->todayAttendance->clock_out) {
            $this->dispatch('notify', message: 'Status absen tidak valid untuk Clock Out.');
            return;
        }

        $employeeId = auth()->user()->employee->id ?? null;

        // Process base64 photo
        $photoPath = null;
        if (preg_match('/^data:image\/(\w+);base64,/', $photoData, $type)) {
            $photoData = substr($photoData, strpos($photoData, ',') + 1);
            $type = strtolower($type[1]);
            if (in_array($type, ['jpg', 'jpeg', 'png', 'webp'])) {
                $photoData = base64_decode(str_replace(' ', '+', $photoData));
                $fileName = 'out_' . $employeeId . '_' . time() . '.' . $type;
                Storage::disk('public')->put('attendance/' . $fileName, $photoData);
                $photoPath = 'attendance/' . $fileName;
            }
        }

        $clockIn = Carbon::parse($this->todayAttendance->clock_in);
        $workHours = now()->diffInMinutes($clockIn) / 60;

        $this->todayAttendance->update([
            'clock_out' => now()->format('H:i:s'),
            'work_hours' => round($workHours, 2),
            'clock_out_lat' => $lat,
            'clock_out_lng' => $lng,
            'clock_out_photo' => $photoPath,
        ]);

        $this->loadTodayAttendance();
        $this->dispatch('notify', message: 'Berhasil Clock Out! Data lokasi tersimpan.');
    }

    public function render()
    {
        $employeeId = auth()->user()->employee->id ?? null;
        $history = collect();

        if ($employeeId) {
            $history = Attendance::where('employee_id', $employeeId)
                ->orderBy('date', 'desc')
                ->paginate(10);
        }

        return view('livewire.my.attendance.attendance-index', [
            'history' => $history
        ]);
    }
}
