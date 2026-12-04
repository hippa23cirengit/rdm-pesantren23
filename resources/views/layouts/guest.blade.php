@props([
    'title' => 'Masuk',
    'split' => false,
])

<!DOCTYPE html>
<html lang="id" data-theme="rdm">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — Rapor Digital MTs Persis 23</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo PPI 23.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-200 text-base-content antialiased">
    <x-ui.toast-stack />

    <main class="flex min-h-screen items-center justify-center px-4 py-8">
        <div class="w-full {{ $split ? 'max-w-4xl' : 'max-w-md' }} space-y-5">
            @unless ($split)
                <header class="flex flex-col items-center gap-2.5 text-center">
                    <img
                        src="{{ asset('images/Logo PPI 23.png') }}"
                        alt="Logo Pesantren Persis 23 Cirengit"
                        class="h-16 w-16 object-contain"
                    />
                    <div class="space-y-0.5">
                        <p class="text-xs font-normal uppercase tracking-widest text-base-content/60">RAPOR DIGITAL</p>
                        <h1 class="text-xl font-bold tracking-tight text-primary">MTs Persis 23 Cirengit</h1>
                        <p class="text-xs text-base-content/65">Sistem Pengolahan Rapor Pesantren</p>
                    </div>
                </header>
            @endunless

            {{ $slot }}

            <p class="text-center text-xs text-base-content/55">
                RDM Internal MTs Persis 23 Cirengit • Layanan Jaringan Lokal Madrasah
            </p>
        </div>
    </main>
</body>
</html>
