<div class="overflow-x-auto rounded-lg border border-slate-200">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                {{ $header }}
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 bg-white">
            {{ $slot }}
        </tbody>
    </table>
    
    @if(isset($pagination))
        <div class="px-6 py-4 bg-white border-t border-slate-200">
            {{ $pagination }}
        </div>
    @endif
</div>
