<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIM Leads PMB') · Universitas XY</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex min-h-16 max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 no-underline">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-blue-700 text-sm font-extrabold tracking-tight text-white">XY</span>
                <span>
                    <span class="block text-sm font-bold tracking-tight text-slate-900">SIM Leads PMB</span>
                    <span class="block text-xs text-slate-500">Universitas XY</span>
                </span>
            </a>
            <nav aria-label="Navigasi utama" class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm">
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.leads.index') }}" class="{{ request()->routeIs('admin.leads.*') ? 'font-semibold text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">Daftar leads</a>
                @endif
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'font-semibold text-blue-700' : 'text-slate-600 hover:text-blue-700' }}">Rekap target</a>
                <span class="hidden h-6 border-l border-slate-200 sm:block" aria-hidden="true"></span>
                <span class="text-slate-600">{{ auth()->user()->name }} <span class="text-slate-400">· {{ auth()->user()->role === 'admin' ? 'Admin' : 'Viewer' }}</span></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-lg border border-slate-200 px-3 py-1.5 font-medium text-slate-700 hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600" type="submit">Keluar</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900" role="note">
            <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 8v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span><strong>Prototipe dengan data contoh.</strong> Bukan sistem resmi Universitas XY; angka rekap bukan hasil aktual.</span>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('success') }}</div>
        @endif

        @if (isset($header))
            <div class="mb-6">{{ $header }}</div>
        @endif

        {{ $slot }}
    </main>
    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap justify-between gap-2 px-4 py-4 text-xs text-slate-500 sm:px-6 lg:px-8">
            <span>SIM Leads PMB · Universitas XY</span>
            <span>Program Studi Teknik Informatika</span>
        </div>
    </footer>
</body>
</html>
