<x-layouts::guest title="Masuk" split>
    @if ($needsInitialSetup ?? false)
        <x-ui.alert variant="info" class="mb-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="font-semibold">Instalasi Baru Terdeteksi</p>
                    <p class="text-xs opacity-90">Lengkapi profil lembaga dan buat akun Super Admin utama sebelum mulai menggunakan aplikasi.</p>
                </div>
                <x-ui.button :href="route('setup.index')" variant="primary" size="sm" icon="admin_panel_settings">
                    Aktivasi &amp; Setup Awal Lembaga
                </x-ui.button>
            </div>
        </x-ui.alert>
    @endif

    <div class="overflow-hidden rounded-box border border-base-300 bg-base-100 shadow-sm">
        <div class="grid md:grid-cols-2">
            <div class="space-y-4 p-6 sm:p-8">
                <div class="flex items-start gap-2.5 border-b border-base-300 pb-3">
                    <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-base-300 rdm-surface-low text-primary">
                        <x-ui.icon name="admin_panel_settings" class="h-4 w-4" />
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-base-content">Masuk ke Aplikasi</h2>
                        <p class="mt-0.5 text-xs text-base-content/65">Gunakan Email, NUPTK, NIK, atau NPSN yang terdaftar</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('login.store') }}" class="space-y-3.5">
                    @csrf

                    <x-ui.input
                        label="Email, NUPTK, NIK, atau NPSN"
                        name="login"
                        type="text"
                        size="md"
                        :value="old('login')"
                        placeholder="Masukkan Email, NUPTK, atau NIK"
                        autocomplete="username"
                        required
                        autofocus
                    />

                    <x-ui.input
                        label="Kata Sandi"
                        name="password"
                        type="password"
                        size="md"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        revealable
                        required
                    />

                    <div class="flex justify-end pt-0.5">
                        <x-ui.button
                            type="button"
                            variant="ghost"
                            size="xs"
                            class="text-primary"
                            onclick="document.getElementById('modal-lupa-sandi').showModal()"
                        >
                            Lupa kata sandi?
                        </x-ui.button>
                    </div>

                    <x-ui.button type="submit" variant="primary" size="md" class="w-full">
                        Masuk
                    </x-ui.button>
                </form>
            </div>

            <div class="order-first flex flex-col items-center justify-center gap-4 border-b border-base-300 rdm-surface-low p-6 text-center md:order-last md:border-b-0 md:border-l sm:p-8">
                <x-ui.brand-logo :logoUrl="$schoolBrand->resolvedAppLogoUrl()" :alt="'Logo ' . $schoolBrand->name" sizeClass="h-24 w-24" iconClass="h-12 w-12" />
                <div class="space-y-1">
                    <p class="text-xs font-normal uppercase tracking-widest text-base-content/60">{{ $schoolBrand->resolvedAppName() }}</p>
                    <h1 class="text-2xl font-bold tracking-tight text-primary">{{ $schoolBrand->name }}</h1>
                    <p class="text-xs text-base-content/65">{{ $schoolBrand->resolvedAppTagline() }}</p>
                    <p class="pt-1 font-mono text-[11px] text-base-content/50 tabular-nums">Versi {{ config('app.version') }}</p>
                </div>
            </div>
        </div>
    </div>

    <x-ui.modal id="modal-lupa-sandi" title="Lupa Kata Sandi">
        <div class="space-y-4">
            <x-ui.alert variant="info">
                {{ $schoolBrand->resolvedLoginHelpText() }}
            </x-ui.alert>

            <div class="flex justify-end border-t border-base-300 pt-3">
                <x-ui.button type="button" variant="primary" size="sm" onclick="document.getElementById('modal-lupa-sandi').close()">
                    Mengerti
                </x-ui.button>
            </div>
        </div>
    </x-ui.modal>
</x-layouts::guest>
