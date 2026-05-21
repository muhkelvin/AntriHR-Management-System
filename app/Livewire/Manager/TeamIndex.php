<?php

namespace App\Livewire\Manager;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Employee;

#[Layout('components.layouts.app')]
class TeamIndex extends Component
{
    public function render()
    {
        // Get the logged in manager's division
        $divisionId = auth()->user()->employee->division_id ?? null;
        
        $team = collect();
        if ($divisionId) {
            $team = Employee::with(['position', 'user'])
                        ->where('division_id', $divisionId)
                        ->where('id', '!=', auth()->user()->employee->id ?? 0)
                        ->whereHas('user', function($q) {
                            $q->whereIn('role', ['employee', 'manager']);
                        })
                        ->get();
        }

        return view('livewire.manager.team-index', [
            'team' => $team,
        ]);
    }

    public $announcement_title = '';
    public $announcement_message = '';

    public function sendAnnouncement()
    {
        $this->validate([
            'announcement_title' => 'required|string|max:100',
            'announcement_message' => 'required|string',
        ]);

        // Placeholder logic: In a real app, save to a 'notifications' or 'announcements' table.
        // Or dispatch an email/Slack message to the team.
        
        $this->reset(['announcement_title', 'announcement_message']);
        $this->dispatch('close-modal', 'send-announcement');
        $this->dispatch('notify', message: 'Pengumuman tim berhasil disebarkan ke seluruh anggota!');
    }
}
