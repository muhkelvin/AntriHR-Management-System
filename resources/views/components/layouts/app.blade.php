<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'AntriHR Management System' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Inter', 'sans-serif'],
                        },
                        colors: {
                            primary: {
                                50: '#eef2ff',
                                100: '#e0e7ff',
                                500: '#6366f1',
                                600: '#4f46e5',
                                700: '#4338ca',
                            }
                        }
                    }
                }
            }
        </script>
    @endif
    
    @livewireStyles
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-800">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex bg-slate-50">
        
        <!-- Sidebar Backdrop (Mobile) -->
        <div x-show="sidebarOpen" class="fixed inset-0 z-20 transition-opacity bg-slate-900/50 lg:hidden" @click="sidebarOpen = false"></div>
        
        <!-- Sidebar -->
        <x-sidebar />

        <!-- Main Content -->
        <div class="flex flex-col flex-1 w-full lg:pl-64">
            
            <!-- Top Navbar -->
            <x-topbar />

            <!-- Page Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>
    <!-- Global Notification Component -->
    <div x-data="{ show: false, message: '' }"
         @notify.window="message = $event.detail.message; show = true; setTimeout(() => show = false, 3000)"
         class="fixed bottom-4 right-4 z-50">
        <div x-show="show" 
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-y-12 opacity-0"
             x-transition:enter-end="translate-y-0 opacity-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-y-0 opacity-100"
             x-transition:leave-end="translate-y-12 opacity-0"
             class="bg-slate-900 text-white px-6 py-3 rounded-xl shadow-xl flex items-center gap-3">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-400"></i>
            <span x-text="message" class="font-medium text-sm"></span>
        </div>
    </div>
    
    @livewireScripts
    <script>
        // Initial render
        lucide.createIcons();
        
        // Re-render after Livewire DOM updates
        document.addEventListener('livewire:initialized', () => {
            Livewire.hook('morph.updated', (el, component) => {
                lucide.createIcons();
            });
        });
    </script>
</body>
</html>
