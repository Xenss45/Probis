<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk staf · SIM Leads PMB</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <main class="mx-auto flex min-h-screen max-w-lg flex-col justify-center px-4 py-10">
        <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-3 no-underline">
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-blue-700 text-sm font-extrabold text-white">XY</span>
            <span>
                <span class="block text-base font-bold text-slate-900">SIM Leads PMB</span>
                <span class="block text-xs text-slate-500">Universitas XY</span>
            </span>
        </a>
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Masuk area staf</h1>
                <p class="mt-1 text-sm text-slate-500">Gunakan akun admin atau viewer yang diberikan.</p>
            </div>
            {{ $slot }}
        </div>
        <p class="mt-5 text-center text-xs text-slate-500">Prototipe dengan data contoh · Bukan sistem resmi Universitas XY</p>
    </main>
</body>
</html>
