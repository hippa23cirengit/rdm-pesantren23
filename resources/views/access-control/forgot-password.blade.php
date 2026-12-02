<x-layouts::guest title="Lupa Kata Sandi">
    <x-ui.card title="Lupa Kata Sandi" subtitle="Tautan pengaturan ulang akan dikirim ke alamat email Anda">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-3">
            @csrf

            <x-ui.input
                label="Alamat Email"
                name="email"
                type="email"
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
            <a href="{{ route('login') }}" class="link link-primary text-xs font-medium">
                Kembali ke halaman masuk
            </a>
        </div>
    </x-ui.card>
</x-layouts::guest>
