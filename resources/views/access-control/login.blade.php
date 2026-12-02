<x-layouts::guest title="Masuk">
    <x-ui.card title="Masuk ke Aplikasi" subtitle="Gunakan Email, NUPTK, atau NIK yang terdaftar">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-3">
            @csrf

            <x-ui.input
                label="Email, NUPTK, atau NIK"
                name="login"
                type="text"
                :value="old('login')"
                placeholder="Contoh: nama@contoh.test atau 16 digit NUPTK/NIK"
                autocomplete="username"
                required
                autofocus
            />

            <x-ui.input
                label="Kata Sandi"
                name="password"
                type="password"
                placeholder="Masukkan kata sandi"
                autocomplete="current-password"
                required
            />

            <div class="flex items-center justify-between gap-2">
                <x-ui.checkbox name="remember" label="Ingat saya di perangkat ini" :checked="(bool) old('remember')" />

                <a href="{{ route('password.request') }}" class="link link-primary text-xs font-medium">
                    Lupa kata sandi?
                </a>
            </div>

            <x-ui.button type="submit" variant="primary" size="md" class="w-full">
                Masuk
            </x-ui.button>
        </form>
    </x-ui.card>
</x-layouts::guest>
