<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Login - AntriHR' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/lucide@latest"></script>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: { sans: ['Inter', 'sans-serif'] },
                        colors: {
                            primary: {
                                50: '#eef2ff', 100: '#e0e7ff', 500: '#6366f1',
                                600: '#4f46e5', 700: '#4338ca',
                            }
                        }
                    }
                }
            }
        </script>
    @endif
    
    @livewireStyles
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-800 h-screen flex items-center justify-center">
    
    {{ $slot }}
    
    @livewireScripts
    <script>lucide.createIcons();</script>
</body>
</html>
