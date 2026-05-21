@props(['href', 'active' => false, 'icon'])

@php
$classes = $active
            ? 'flex items-center gap-3 px-3 py-2.5 rounded-lg bg-primary-50 text-primary-600 font-semibold transition-colors relative before:absolute before:left-0 before:top-2 before:bottom-2 before:w-1 before:bg-primary-600 before:rounded-r'
            : 'flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900 transition-colors';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    <i data-lucide="{{ $icon }}" class="w-5 h-5 {{ $active ? 'text-primary-600' : 'text-slate-400' }}"></i>
    {{ $slot }}
</a>
