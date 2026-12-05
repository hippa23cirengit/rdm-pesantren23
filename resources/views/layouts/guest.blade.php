@props([
    'title' => 'Masuk',
    'split' => false,
])

@php
    $appName = $schoolBrand->resolvedAppName();
    $appLogoUrl = $schoolBrand->resolvedAppLogoUrl();
    $faviconUrl = $appLogoUrl ?? asset('favicon.ico');
@endphp

<!DOCTYPE html>
<html lang="id" data-theme="rdm">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — {{ $appName }} {{ $schoolBrand->name }}</title>
    <link rel="icon" href="{{ $faviconUrl }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-200 text-base-content antialiased">
    <x-ui.toast-stack />

    <main class="flex min-h-screen items-center justify-center px-4 py-8">
        <div class="w-full {{ $split ? 'max-w-4xl' : 'max-w-md' }} space-y-5">
            @unless ($split)
                <header class="flex flex-col items-center gap-2.5 text-center">
                    <x-ui.brand-logo :logoUrl="$appLogoUrl" :alt="'Logo ' . $schoolBrand->name" sizeClass="h-16 w-16" iconClass="h-8 w-8" />
                    <div class="space-y-0.5">
                        <p class="text-xs font-normal uppercase tracking-widest text-base-content/60">{{ $appName }}</p>
                        <h1 class="text-xl font-bold tracking-tight text-primary">{{ $schoolBrand->name }}</h1>
                        <p class="text-xs text-base-content/65">{{ $schoolBrand->resolvedAppTagline() }}</p>
                    </div>
                </header>
            @endunless

            {{ $slot }}

            <p class="text-center text-xs text-base-content/55">
                {{ $appName }} {{ $schoolBrand->name }} • Layanan Akademik {{ $schoolBrand->resolvedInstitutionLabel() }}
            </p>
        </div>
    </main>
</body>
</html>
