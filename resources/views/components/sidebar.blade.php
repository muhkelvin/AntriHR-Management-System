<aside 
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
    class="fixed inset-y-0 left-0 z-30 w-64 transition-transform duration-300 ease-in-out bg-white border-r border-slate-200 lg:translate-x-0 lg:fixed lg:inset-0 flex flex-col">
    
    <!-- Logo -->
    <div class="flex items-center justify-center h-16 border-b border-slate-100 px-6">
        <div class="flex items-center gap-2 font-bold text-xl text-primary-600">
            <i data-lucide="building-2" class="w-6 h-6"></i>
            <span>AntriHR</span>
        </div>
    </div>

    <!-- Navigation -->
    <div class="flex-1 overflow-y-auto py-4">
        <nav class="px-3 space-y-1">
            <x-sidebar-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" icon="layout-dashboard">
                Dashboard
            </x-sidebar-link>
            
            <!-- Admin / HR Only -->
            @if(auth()->check() && in_array(auth()->user()->role, ['super_admin', 'hr_manager']))
            <div class="pt-4 pb-1">
                <p class="px-3 text-xs font-semibold uppercase text-slate-400">Master Data</p>
            </div>
            <x-sidebar-link href="{{ route('admin.employees.index') }}" :active="request()->routeIs('admin.employees.*')" icon="users">
                Karyawan
            </x-sidebar-link>
            <x-sidebar-link href="{{ route('admin.divisions.index') }}" :active="request()->routeIs('admin.divisions.*')" icon="network">
                Divisi & Jabatan
            </x-sidebar-link>
            
            <div class="pt-4 pb-1">
                <p class="px-3 text-xs font-semibold uppercase text-slate-400">HR Operations</p>
            </div>
            <x-sidebar-link href="{{ route('admin.attendance.index') }}" :active="request()->routeIs('admin.attendance.*')" icon="clock">
                Kehadiran
            </x-sidebar-link>
            <x-sidebar-link href="{{ route('admin.payroll.index') }}" :active="request()->routeIs('admin.payroll.*')" icon="banknote">
                Payroll
            </x-sidebar-link>
            <x-sidebar-link href="{{ route('admin.shifts.index') }}" :active="request()->routeIs('admin.shifts.*')" icon="calendar-days">
                Jadwal Shift
            </x-sidebar-link>
            <x-sidebar-link href="{{ route('admin.kpi.index') }}" :active="request()->routeIs('admin.kpi.*')" icon="target">
                Penilaian KPI
            </x-sidebar-link>
            @endif

            <!-- Managerial -->
            @if(auth()->check() && in_array(auth()->user()->role, ['manager', 'hr_manager', 'super_admin']))
            <div class="pt-4 pb-1">
                <p class="px-3 text-xs font-semibold uppercase text-slate-400">Manajerial</p>
            </div>
            <x-sidebar-link href="{{ route('manager.team') }}" :active="request()->routeIs('manager.team')" icon="users">
                Tim Saya
            </x-sidebar-link>
            <x-sidebar-link href="{{ route('manager.shifts') }}" :active="request()->routeIs('manager.shifts')" icon="calendar-days">
                Jadwal Shift Tim
            </x-sidebar-link>
            <x-sidebar-link href="{{ route('manager.attendance') }}" :active="request()->routeIs('manager.attendance')" icon="clock">
                Kehadiran Tim
            </x-sidebar-link>
            <x-sidebar-link href="{{ route('manager.leave_approvals') }}" :active="request()->routeIs('manager.leave_approvals')" icon="check-square">
                Approval Cuti
            </x-sidebar-link>
            <x-sidebar-link href="{{ route('manager.payroll') }}" :active="request()->routeIs('manager.payroll')" icon="banknote">
                Gaji Tim
            </x-sidebar-link>
            <x-sidebar-link href="{{ route('manager.kpi_input') }}" :active="request()->routeIs('manager.kpi_input')" icon="pen-tool">
                Input KPI
            </x-sidebar-link>
            @endif
            
            <!-- Employee Self Service -->
            <div class="pt-4 pb-1">
                <p class="px-3 text-xs font-semibold uppercase text-slate-400">Self Service</p>
            </div>
            <x-sidebar-link href="{{ route('my.profile') }}" :active="request()->routeIs('my.profile')" icon="user">
                Profil Saya
            </x-sidebar-link>
            <x-sidebar-link href="{{ route('my.attendance') }}" :active="request()->routeIs('my.attendance')" icon="clock">
                Kehadiran (Absen)
            </x-sidebar-link>
            <x-sidebar-link href="{{ route('my.schedule') }}" :active="request()->routeIs('my.schedule')" icon="calendar-days">
                Jadwal Shift
            </x-sidebar-link>
            <x-sidebar-link href="{{ route('my.leave.index') }}" :active="request()->routeIs('my.leave.*')" icon="calendar">
                Pengajuan Cuti
            </x-sidebar-link>
            <x-sidebar-link href="{{ route('my.payslips') }}" :active="request()->routeIs('my.payslips')" icon="file-text">
                Slip Gaji
            </x-sidebar-link>

        </nav>
    </div>

    <!-- User Profile at bottom -->
    <div class="p-4 border-t border-slate-100">
        <div class="flex items-center gap-3">
            <x-avatar name="{{ auth()->user()?->name ?? 'User' }}" />
            <div class="flex flex-col">
                <span class="text-sm font-semibold text-slate-700 truncate w-32">{{ auth()->user()?->name ?? 'User Name' }}</span>
                <span class="text-xs text-slate-500 truncate w-32">{{ auth()->user()?->role ?? 'Role' }}</span>
            </div>
        </div>
    </div>
</aside>
