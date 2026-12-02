@props([
    'title' => 'Masuk',
])

<!DOCTYPE html>
<html lang="id" data-theme="rdm">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — RDM Internal MTs Persis 23</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo PPI 23.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-200 text-base-content antialiased">
    <main class="flex min-h-screen items-center justify-center p-4">
        <div class="w-full max-w-md space-y-4">
            <div class="flex flex-col items-center gap-2 text-center">
                <img
                    src="{{ asset('images/Logo PPI 23.png') }}"
                    alt="Logo Pesantren Persis 23 Cirengit"
                    class="h-16 w-16 object-contain"
                />
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-primary">RDM Internal</p>
                    <h1 class="text-lg font-bold text-base-content">MTs Persis 23 Cirengit</h1>
                    <p class="text-xs text-base-content/60">Sistem Pengolahan Rapor Pesantren &amp; Madrasah</p>
                </div>
            </div>

            {{ $slot }}
        </div>
    </main>
</body>
</html>
