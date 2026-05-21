<div>
    <x-page-header :title="$pageName" :breadcrumbs="['Dashboard' => route('dashboard'), $pageName => null]" />

    <x-card>
        <x-empty-state 
            title="Sedang Dalam Pengembangan" 
            description="UI/UX untuk {{ $pageName }} ini belum selesai dibuat. Kita akan mengerjakannya di tahap selanjutnya!" 
            icon="hammer" 
        >
            <x-slot:action>
                <x-button variant="primary" onclick="window.history.back()">Kembali</x-button>
            </x-slot:action>
        </x-empty-state>
    </x-card>
</div>
