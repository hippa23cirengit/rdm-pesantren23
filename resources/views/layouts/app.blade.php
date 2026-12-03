@props([
    'title' => 'RDM Internal MTs Persis 23',
    'activePeriod' => null,
])

@php
    $activeMode = $workspaceContext['mode'] ?? 'monitoring';
    $canSwitchMode = $workspaceContext['canSwitch'] ?? false;
    $resolvedPeriod = $activePeriod ?? $activePeriodLabel ?? 'Belum dikonfigurasi';
@endphp

<!DOCTYPE html>
<html lang="id" data-theme="rdm">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — RDM MTs Persis 23</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo PPI 23.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-base-200 text-base-content antialiased">
    <div class="drawer lg:drawer-open">
        <input id="rdm-sidebar" type="checkbox" class="drawer-toggle" />

        <div class="drawer-content flex min-h-screen flex-col">
            <header class="navbar min-h-14 border-b border-base-300 bg-base-100 px-4">
                <div class="flex flex-1 items-center gap-3">
                    <label for="rdm-sidebar" class="btn btn-ghost btn-sm btn-square lg:hidden" aria-label="Buka menu navigasi">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </label>
                    <h1 class="text-sm font-semibold text-base-content">{{ $title }}</h1>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if ($canSwitchMode)
                        <div class="flex items-center rounded-field border border-base-300 bg-base-200 p-0.5">
                            <form method="POST" action="{{ route('workspace-mode.store') }}">
                                @csrf
                                <x-ui.input type="hidden" name="mode" value="admin" />
                                <x-ui.button
                                    type="submit"
                                    :variant="$activeMode === 'admin' ? 'primary' : 'ghost'"
                                    size="xs"
                                >
                                    Mode Admin
                                </x-ui.button>
                            </form>
                            <form method="POST" action="{{ route('workspace-mode.store') }}">
                                @csrf
                                <x-ui.input type="hidden" name="mode" value="guru" />
                                <x-ui.button
                                    type="submit"
                                    :variant="$activeMode === 'guru' ? 'primary' : 'ghost'"
                                    size="xs"
                                >
                                    Mode Guru
                                </x-ui.button>
                            </form>
                        </div>
                    @endif
                    <x-ui.badge variant="accent">Periode: {{ $resolvedPeriod }}</x-ui.badge>
                    @isset($headerActions)
                        {{ $headerActions }}
                    @endisset
                </div>
            </header>

            <main class="flex-1 p-4 lg:p-6">
                {{ $slot }}
            </main>
        </div>

        <aside class="drawer-side z-30">
            <label for="rdm-sidebar" aria-label="Tutup menu navigasi" class="drawer-overlay"></label>
            <div class="flex min-h-full w-68 flex-col border-r border-base-300 bg-base-100">
                <div class="flex h-14 items-center gap-2.5 border-b border-base-300 px-4">
                    <img
                        src="{{ asset('images/Logo PPI 23.png') }}"
                        alt="Logo Pesantren Persis 23 Cirengit"
                        class="h-8 w-8 shrink-0 object-contain"
                    />
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold tracking-tight text-primary">RDM Internal</p>
                        <p class="truncate text-xs text-base-content/60">MTs Persis 23 Cirengit</p>
                    </div>
                </div>

                <nav class="menu w-full flex-1 gap-1 p-3 text-sm" aria-label="Navigasi Utama">
                    @isset($sidebar)
                        {{ $sidebar }}
                    @elseif ($activeMode === 'admin')
                        <li>
                            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'menu-active' : '' }}">
                                Dashboard
                            </a>
                        </li>

                        @can('academic.settings.manage')
                            <li>
                                <a href="{{ route('academic.school') }}" class="{{ request()->routeIs('academic.school') ? 'menu-active' : '' }}">
                                    Profil Madrasah
                                </a>
                            </li>
                        @endcan

                        <li class="menu-title pt-2 text-[11px] uppercase tracking-wider text-base-content/50">
                            Pengaturan
                        </li>

                        @if (auth()->user()?->can('academic.settings.manage') || auth()->user()?->can('academic.subjects.manage'))
                            <li>
                                <details @if (request()->routeIs('academic.index', 'academic.subjects', 'academic.classrooms')) open @endif>
                                    <summary>Lembaga</summary>
                                    <ul>
                                        @can('academic.settings.manage')
                                            <li><a href="{{ route('academic.index') }}" class="{{ request()->routeIs('academic.index') ? 'menu-active' : '' }}">Pengaturan Akademik</a></li>
                                        @endcan
                                        @can('academic.subjects.manage')
                                            <li><a href="{{ route('academic.subjects') }}" class="{{ request()->routeIs('academic.subjects') ? 'menu-active' : '' }}">Mata Pelajaran &amp; KKM</a></li>
                                            <li><a href="{{ route('academic.classrooms') }}" class="{{ request()->routeIs('academic.classrooms') ? 'menu-active' : '' }}">Kelas / Rombel</a></li>
                                        @endcan
                                    </ul>
                                </details>
                            </li>
                        @endif

                        @if (auth()->user()?->can('access_control.users.manage') || auth()->user()?->can('academic.subjects.manage'))
                            <li>
                                <details @if (request()->routeIs('users.*', 'academic.assignments')) open @endif>
                                    <summary>Guru</summary>
                                    <ul>
                                        @can('access_control.users.manage')
                                            <li><a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'menu-active' : '' }}">Data Guru &amp; Akun</a></li>
                                        @endcan
                                        @can('academic.subjects.manage')
                                            <li><a href="{{ route('academic.assignments') }}" class="{{ request()->routeIs('academic.assignments') ? 'menu-active' : '' }}">Mengajar (Pengampu)</a></li>
                                        @endcan
                                    </ul>
                                </details>
                            </li>
                        @endif

                        @can('students.records.manage')
                            <li>
                                <details @if (request()->routeIs('students.*')) open @endif>
                                    <summary>Santri</summary>
                                    <ul>
                                        <li><a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.index') ? 'menu-active' : '' }}">Data Santri</a></li>
                                        <li><a href="{{ route('students.transfers') }}" class="{{ request()->routeIs('students.transfers') ? 'menu-active' : '' }}">Pindah Kelas</a></li>
                                        <li><a href="{{ route('students.promotions') }}" class="{{ request()->routeIs('students.promotions') ? 'menu-active' : '' }}">Naik Kelas</a></li>
                                        <li><a href="{{ route('students.alumni') }}" class="{{ request()->routeIs('students.alumni') ? 'menu-active' : '' }}">Alumni &amp; Mutasi Keluar</a></li>
                                    </ul>
                                </details>
                            </li>
                        @endcan

                        @if (auth()->user()?->can('report_cards.ledger.view') || auth()->user()?->can('homeroom.extracurricular.manage') || auth()->user()?->can('academic.settings.manage'))
                            <li>
                                <details @if (request()->routeIs('homeroom.extracurriculars', 'report-cards.*', 'grading.status')) open @endif>
                                    <summary>Rapor</summary>
                                    <ul>
                                        @can('homeroom.extracurricular.manage')
                                            <li><a href="{{ route('homeroom.extracurriculars') }}" class="{{ request()->routeIs('homeroom.extracurriculars') ? 'menu-active' : '' }}">Ekstrakurikuler</a></li>
                                        @endcan
                                        @can('academic.settings.manage')
                                            <li><a href="{{ route('report-cards.settings') }}" class="{{ request()->routeIs('report-cards.settings') ? 'menu-active' : '' }}">Pengaturan Cetak</a></li>
                                        @endcan
                                        @can('homeroom.progress.view')
                                            <li><a href="{{ route('grading.status') }}" class="{{ request()->routeIs('grading.status') ? 'menu-active' : '' }}">Status Nilai</a></li>
                                        @endcan
                                        @can('report_cards.ledger.view')
                                            <li><a href="{{ route('report-cards.index') }}" class="{{ request()->routeIs('report-cards.index') ? 'menu-active' : '' }}">Leger &amp; Cetak Rapor</a></li>
                                        @endcan
                                    </ul>
                                </details>
                            </li>
                        @endif

                        @can('access_control.users.manage')
                            <li class="menu-title pt-2 text-[11px] uppercase tracking-wider text-base-content/50">
                                Administrasi
                            </li>
                            <li>
                                <a href="{{ route('access-control.roles') }}" class="{{ request()->routeIs('access-control.roles') ? 'menu-active' : '' }}">
                                    Kelola Admin &amp; Peran
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('access-control.backup') }}" class="{{ request()->routeIs('access-control.backup') ? 'menu-active' : '' }}">
                                    Backup &amp; Restore
                                </a>
                            </li>
                        @endcan
                    @elseif ($activeMode === 'guru')
                        <li>
                            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'menu-active' : '' }}">
                                Dashboard
                            </a>
                        </li>

                        @can('grading.scores.input')
                            <li class="menu-title pt-2 text-[11px] uppercase tracking-wider text-base-content/50">
                                Mata Pelajaran Diampu
                            </li>
                            @foreach ($teacherSidebar['subjects'] ?? [] as $subjectMenu)
                                <li>
                                    <details @if (request()->routeIs('grading.index', 'grading.weights', 'grading.sumatif', 'grading.sas') && request()->query('mapel') === $subjectMenu['code']) open @endif>
                                        <summary>{{ $subjectMenu['name'] }}</summary>
                                        <ul>
                                            @foreach ($subjectMenu['classes'] as $classItem)
                                                @php
                                                    $isActiveClass = request()->routeIs('grading.index', 'grading.weights', 'grading.sumatif', 'grading.sas')
                                                        && request()->query('mapel') === $subjectMenu['code']
                                                        && request()->query('kelas') === $classItem['name'];
                                                @endphp
                                                <li>
                                                    <a
                                                        href="{{ route('grading.index', ['mapel' => $subjectMenu['code'], 'kelas' => $classItem['name']]) }}"
                                                        class="justify-between {{ $isActiveClass ? 'menu-active' : '' }}"
                                                    >
                                                        <span>{{ $classItem['name'] }}</span>
                                                        @if ($classItem['submitted'])
                                                            <x-ui.badge variant="success" size="xs">Terkirim</x-ui.badge>
                                                        @else
                                                            <x-ui.badge variant="error" size="xs">Belum</x-ui.badge>
                                                        @endif
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </details>
                                </li>
                            @endforeach
                        @endcan

                        @if (auth()->user()?->can('homeroom.attendance.manage') || auth()->user()?->can('homeroom.notes.edit') || auth()->user()?->can('homeroom.extracurricular.manage'))
                            <li class="menu-title pt-2 text-[11px] uppercase tracking-wider text-base-content/50">
                                Tugas Tambahan
                            </li>

                            @can('homeroom.extracurricular.manage')
                                <li>
                                    <details @if (request()->routeIs('homeroom.extracurricular-duty')) open @endif>
                                        <summary>Ekstrakurikuler</summary>
                                        <ul>
                                            @foreach ($teacherSidebar['extracurriculars'] ?? [] as $ekskulItem)
                                                <li>
                                                    <a
                                                        href="{{ route('homeroom.extracurricular-duty', ['ekskul' => $ekskulItem['id']]) }}"
                                                        class="{{ request()->routeIs('homeroom.extracurricular-duty') ? 'menu-active' : '' }}"
                                                    >
                                                        {{ $ekskulItem['name'] }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </details>
                                </li>
                            @endcan

                            @can('homeroom.notes.edit')
                                <li>
                                    <details @if (request()->routeIs('homeroom.index', 'homeroom.students', 'homeroom.attendance', 'homeroom.achievements', 'homeroom.notes', 'report-cards.index')) open @endif>
                                        <summary>Wali Kelas ({{ $teacherSidebar['homeroom_classroom'] ?? 'Kelas Binaan' }})</summary>
                                        <ul>
                                            <li><a href="{{ route('homeroom.students') }}" class="{{ request()->routeIs('homeroom.students') ? 'menu-active' : '' }}">Data Santri Kelas</a></li>
                                            <li><a href="{{ route('homeroom.index') }}" class="{{ request()->routeIs('homeroom.index') ? 'menu-active' : '' }}">Status &amp; Nilai Kelas</a></li>
                                            <li><a href="{{ route('homeroom.attendance') }}" class="{{ request()->routeIs('homeroom.attendance') ? 'menu-active' : '' }}">Absensi &amp; Kepribadian</a></li>
                                            <li><a href="{{ route('homeroom.achievements') }}" class="{{ request()->routeIs('homeroom.achievements') ? 'menu-active' : '' }}">Prestasi Santri</a></li>
                                            <li><a href="{{ route('homeroom.notes') }}" class="{{ request()->routeIs('homeroom.notes') ? 'menu-active' : '' }}">Catatan &amp; Rapor Kelas</a></li>
                                            @can('report_cards.ledger.view')
                                                <li><a href="{{ route('report-cards.index') }}" class="{{ request()->routeIs('report-cards.index') ? 'menu-active' : '' }}">Leger &amp; Cetak Rapor</a></li>
                                            @endcan
                                        </ul>
                                    </details>
                                </li>
                            @endcan
                        @endif
                    @else
                        <li>
                            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'menu-active' : '' }}">
                                Dashboard
                            </a>
                        </li>
                        @can('homeroom.progress.view')
                            <li><a href="{{ route('grading.status') }}" class="{{ request()->routeIs('grading.status') ? 'menu-active' : '' }}">Status Nilai</a></li>
                        @endcan
                        @can('report_cards.ledger.view')
                            <li><a href="{{ route('report-cards.index') }}" class="{{ request()->routeIs('report-cards.index') ? 'menu-active' : '' }}">Leger &amp; Cetak Rapor</a></li>
                        @endcan
                    @endisset
                </nav>

                @isset($sidebarFooter)
                    <div class="border-t border-base-300 p-3 text-xs text-base-content/70">
                        {{ $sidebarFooter }}
                    </div>
                @elseif (auth()->check())
                    <div class="space-y-2 border-t border-base-300 p-3 text-xs">
                        <div>
                            <p class="font-semibold text-base-content">{{ auth()->user()->name }}</p>
                            <p class="truncate text-base-content/60">{{ auth()->user()->nuptk ?? auth()->user()->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-ui.button type="submit" variant="ghost" size="sm" class="w-full justify-start text-error">
                                Keluar
                            </x-ui.button>
                        </form>
                    </div>
                @endisset
            </div>
        </aside>
    </div>

    @livewireScripts
</body>
</html>
