@props(['name', 'size' => 'md', 'color' => 'indigo'])

@php
    $initials = collect(explode(' ', $name))->map(fn($n) => substr($n, 0, 1))->take(2)->join('');
    
    $sizes = [
        'sm' => 'w-8 h-8 text-xs',
        'md' => 'w-10 h-10 text-sm',
        'lg' => 'w-12 h-12 text-base',
        'xl' => 'w-16 h-16 text-lg',
    ];
    
    $colors = [
        'indigo' => 'bg-indigo-100 text-indigo-700',
        'emerald' => 'bg-emerald-100 text-emerald-700',
        'rose' => 'bg-rose-100 text-rose-700',
        'amber' => 'bg-amber-100 text-amber-700',
        'slate' => 'bg-slate-100 text-slate-700',
    ];
@endphp

<div class="inline-flex items-center justify-center rounded-full font-bold uppercase ring-2 ring-white shadow-sm {{ $sizes[$size] ?? $sizes['md'] }} {{ $colors[$color] ?? $colors['indigo'] }}">
    {{ $initials }}
</div>
