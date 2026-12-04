<x-layouts::guest title="Lupa Kata Sandi">
    <x-ui.card title="Lupa Kata Sandi" subtitle="Tautan pengaturan ulang akan dikirim ke alamat email Anda" icon="info">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-3.5">
            @csrf

            <x-ui.input
                label="Alamat Email"
                name="email"
                type="email"
                size="md"
                :value="old('email')"
                placeholder="Masukkan alamat email akun Anda"
                autocomplete="email"
                required
                autofocus
            />

            <x-ui.button type="submit" variant="primary" size="md" class="w-full">
                Kirim Tautan Atur Ulang
            </x-ui.button>
        </form>

        <div class="border-t border-base-300 pt-3 text-center">
            <a href="{{ route('login') }}" class="link link-primary inline-flex items-center gap-1 text-xs font-medium">
                <x-ui.icon name="arrow_left" class="h-3.5 w-3.5" />
                <span>Kembali ke halaman masuk</span>
            </a>
        </div>
    </x-ui.card>
</x-layouts::guest>
