@props(['name', 'label' => null, 'error' => null, 'type' => 'text', 'icon' => null])

<div class="mb-4">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-slate-700 mb-1.5">{{ $label }}</label>
    @endif
    <div class="relative">
        @if($icon)
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i data-lucide="{{ $icon }}" class="w-5 h-5 text-slate-400"></i>
            </div>
        @endif
        
        <input 
            type="{{ $type }}" 
            name="{{ $name }}" 
            id="{{ $name }}"
            {{ $attributes->merge([
                'class' => 'block w-full rounded-lg border-slate-200 shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm text-slate-900 placeholder-slate-400 transition-colors' 
                . ($icon ? ' pl-10' : '')
                . ($error ? ' border-rose-300 text-rose-900 placeholder-rose-300 focus:ring-rose-500 focus:border-rose-500' : '')
            ]) }}
        >
    </div>
    @if($error)
        <p class="mt-1.5 text-sm text-rose-500 flex items-center gap-1">
            <i data-lucide="alert-circle" class="w-4 h-4"></i>
            {{ $error }}
        </p>
    @endif
</div>
