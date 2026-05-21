@props(['title', 'value', 'icon', 'trend' => null, 'trendUp' => true, 'color' => 'primary'])

@php
    $iconBgColors = [
        'primary' => 'bg-primary-50 text-primary-600',
        'success' => 'bg-emerald-50 text-emerald-600',
        'warning' => 'bg-amber-50 text-amber-600',
        'danger' => 'bg-rose-50 text-rose-600',
    ];
@endphp

<div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:shadow transition-shadow">
    <div class="flex items-center justify-between">
        <div class="flex-1">
            <p class="text-sm font-medium text-slate-500 truncate">{{ $title }}</p>
            <div class="mt-2 flex items-baseline gap-2">
                <h3 class="text-2xl font-bold text-slate-900">{{ $value }}</h3>
                
                @if($trend)
                    <span class="inline-flex items-center text-sm font-medium {{ $trendUp ? 'text-emerald-600' : 'text-rose-600' }}">
                        <i data-lucide="{{ $trendUp ? 'trending-up' : 'trending-down' }}" class="w-4 h-4 mr-1"></i>
                        {{ $trend }}
                    </span>
                @endif
            </div>
        </div>
        
        <div class="p-3 rounded-xl {{ $iconBgColors[$color] ?? $iconBgColors['primary'] }}">
            <i data-lucide="{{ $icon }}" class="w-6 h-6"></i>
        </div>
    </div>
</div>
