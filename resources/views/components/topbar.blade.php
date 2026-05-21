<header class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8 bg-white border-b border-slate-200 sticky top-0 z-10 shadow-sm shadow-slate-100/50">
    <div class="flex items-center gap-4">
        <button @click="sidebarOpen = true" class="p-2 text-slate-500 rounded-lg hover:bg-slate-100 lg:hidden">
            <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
        
        <div class="hidden sm:block">
            <!-- Breadcrumbs or Page context can go here -->
            <span class="text-sm font-medium text-slate-500">AntriHR / Workspace</span>
        </div>
    </div>

    <div class="flex items-center gap-4">
        <!-- Notification Bell -->
        <div x-data="{ notifOpen: false }" class="relative">
            <button @click="notifOpen = !notifOpen" @click.away="notifOpen = false" class="relative p-2 text-slate-400 rounded-full hover:bg-slate-50 hover:text-slate-600 transition-colors">
                <i data-lucide="bell" class="w-5 h-5"></i>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white"></span>
            </button>
            
            <!-- Dropdown Notif -->
            <div x-show="notifOpen" style="display: none;" x-transition.opacity class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-slate-100 py-2 z-50">
                <div class="px-4 py-2 border-b border-slate-100 flex justify-between items-center">
                    <span class="font-semibold text-slate-800">Notifikasi</span>
                    <a href="#" class="text-xs text-primary-600 hover:text-primary-700">Tandai sudah dibaca</a>
                </div>
                
                <div class="max-h-80 overflow-y-auto">
                    <!-- Item 1 -->
                    <a href="#" class="block px-4 py-3 hover:bg-slate-50 transition-colors border-b border-slate-50">
                        <div class="flex gap-3">
                            <div class="mt-1 h-8 w-8 rounded-full bg-emerald-50 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-slate-800 font-medium">Pengajuan cuti disetujui</p>
                                <p class="text-xs text-slate-500 mt-0.5">Cuti tahunan Anda telah disetujui oleh manager.</p>
                                <p class="text-xs text-slate-400 mt-1">10 menit yang lalu</p>
                            </div>
                        </div>
                    </a>
                    <!-- Item 2 -->
                    <a href="#" class="block px-4 py-3 hover:bg-slate-50 transition-colors">
                        <div class="flex gap-3">
                            <div class="mt-1 h-8 w-8 rounded-full bg-amber-50 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="alert-circle" class="w-4 h-4 text-amber-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-slate-800 font-medium">Perbarui data profil</p>
                                <p class="text-xs text-slate-500 mt-0.5">Harap unggah dokumen KTP terbaru Anda.</p>
                                <p class="text-xs text-slate-400 mt-1">2 jam yang lalu</p>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="px-4 py-2 border-t border-slate-100 text-center">
                    <a href="{{ route('notifications') }}" class="text-sm font-medium text-primary-600 hover:text-primary-700">Lihat semua notifikasi</a>
                </div>
            </div>
        </div>
        
        <div class="h-8 w-px bg-slate-200"></div>
        
        <!-- Profile Dropdown (Simplified) -->
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" @click.away="open = false" class="flex items-center gap-2 p-1 rounded-full hover:bg-slate-50 transition-colors">
                <x-avatar name="{{ auth()->user()?->name ?? 'User' }}" size="sm" />
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i>
            </button>
            
            <div x-show="open" x-transition.opacity class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 py-1 z-50">
                <a href="{{ route('my.profile') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-primary-600">Profile Settings</a>
                <div class="h-px bg-slate-100 my-1"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-rose-600 hover:bg-rose-50">Log Out</button>
                </form>
            </div>
        </div>
    </div>
</header>
