@props(['title', 'breadcrumbs' => []])

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">{{ $title }}</h1>
        
        @if(count($breadcrumbs) > 0)
            <nav class="mt-1 flex text-sm text-slate-500" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('dashboard') }}" class="hover:text-primary-600 transition-colors">
                            <i data-lucide="home" class="w-4 h-4"></i>
                        </a>
                    </li>
                    
                    @foreach($breadcrumbs as $label => $url)
                        <li>
                            <div class="flex items-center">
                                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 mx-1"></i>
                                @if($url)
                                    <a href="{{ $url }}" class="hover:text-primary-600 transition-colors">{{ $label }}</a>
                                @else
                                    <span class="text-slate-700 font-medium">{{ $label }}</span>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif
    </div>
    
    @if(isset($actions))
        <div class="flex items-center gap-3">
            {{ $actions }}
        </div>
    @endif
</div>
