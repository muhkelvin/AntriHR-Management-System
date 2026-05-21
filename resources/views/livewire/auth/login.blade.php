<div class="w-full max-w-md px-6">
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center p-3 bg-primary-600 rounded-xl mb-4 shadow-lg shadow-primary-600/20">
            <i data-lucide="building-2" class="w-8 h-8 text-white"></i>
        </div>
        <h2 class="text-2xl font-bold text-slate-900">Masuk ke AntriHR</h2>
        <p class="text-sm text-slate-500 mt-2">Sistem Informasi Manajemen SDM</p>
    </div>

    <x-card>
        <form wire:submit="login" class="space-y-4">
            
            <x-input 
                name="email" 
                label="Alamat Email" 
                type="email" 
                icon="mail" 
                wire:model="email" 
                :error="$errors->first('email')" 
                placeholder="admin@antrihr.co.id" 
                required 
            />

            <x-input 
                name="password" 
                label="Password" 
                type="password" 
                icon="lock" 
                wire:model="password" 
                :error="$errors->first('password')" 
                placeholder="••••••••" 
                required 
            />

            <div class="flex items-center justify-between mt-4 mb-6">
                <label class="flex items-center gap-2">
                    <input type="checkbox" wire:model="remember" class="rounded border-slate-300 text-primary-600 shadow-sm focus:ring-primary-500">
                    <span class="text-sm text-slate-600">Ingat saya</span>
                </label>

                <a href="#" class="text-sm font-medium text-primary-600 hover:text-primary-500">Lupa password?</a>
            </div>

            <x-button type="submit" variant="primary" class="w-full justify-center">
                <span wire:loading.remove wire:target="login">Masuk</span>
                <span wire:loading wire:target="login" class="flex items-center gap-2">
                    <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Memproses...
                </span>
            </x-button>
            
        </form>
    </x-card>
    
    <div class="mt-6 text-center text-sm text-slate-500">
        Email default admin: <span class="font-semibold text-slate-700">admin@antrihr.co.id</span><br>
        Password: <span class="font-semibold text-slate-700">password</span>
    </div>
</div>
