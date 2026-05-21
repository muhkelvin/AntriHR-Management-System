@props([
    'title' => 'No Data Found',
    'description' => 'There is no data to display right now.',
    'icon' => 'folder-open',
])

<div class="flex flex-col items-center justify-center p-12 text-center bg-white rounded-xl border border-slate-200 border-dashed">
    <div class="p-4 bg-slate-50 rounded-full mb-4">
        <i data-lucide="{{ $icon }}" class="w-10 h-10 text-slate-400"></i>
    </div>
    <h3 class="text-lg font-medium text-slate-900">{{ $title }}</h3>
    <p class="mt-1 text-sm text-slate-500 max-w-sm mx-auto">{{ $description }}</p>
    
    @if(isset($action))
        <div class="mt-6">
            {{ $action }}
        </div>
    @endif
</div>
