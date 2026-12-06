<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-blue-700">Pemantauan penerimaan</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Rekap target usulan</h1>
                <p class="mt-1 text-sm text-slate-500">Ringkasan alur leads dan kecepatan tindak lanjut.</p>
            </div>
            <a href="{{ route('reports.csv') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 3v9m0 0 3.5-3.5M10 12 6.5 8.5M4 13v3h12v-3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Ekspor CSV
            </a>
        </div>
    </x-slot>

    <div class="mb-5 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
        <strong>Data contoh, bukan hasil aktual.</strong> Kartu indikator di bawah adalah target usulan untuk prototipe.
    </div>

    <section aria-labelledby="k01-title">
        <div class="mb-3 flex flex-wrap items-baseline justify-between gap-2">
            <h2 id="k01-title" class="text-base font-bold text-slate-900">K-01 · Kecepatan kontak pertama</h2>
            <span class="text-xs font-semibold text-blue-700">Target usulan: kurang dari 15 menit</span>
        </div>
        <div class="grid gap-4 sm:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Rata-rata waktu kontak</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $averageMinutes !== null ? number_format($averageMinutes, 1, ',', '.') : '—' }} <span class="text-base font-semibold text-slate-500">menit</span></p>
                <p class="mt-2 text-xs text-slate-500">Kondisi awal pembanding: rata-rata 14 jam (840 menit).</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Median waktu kontak</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $medianMinutes !== null ? number_format($medianMinutes, 1, ',', '.') : '—' }} <span class="text-base font-semibold text-slate-500">menit</span></p>
                <p class="mt-2 text-xs text-slate-500">Dihitung dari {{ $contactedCount }} lead yang sudah dihubungi.</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Dihubungi &lt; 15 menit</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ number_format($underFifteenPercent, 1, ',', '.') }}<span class="text-lg">%</span></p>
                <p class="mt-2 text-xs text-slate-500">Persentase dari lead dengan waktu kontak tercatat.</p>
            </article>
        </div>
    </section>

    <section class="mt-7 grid gap-4 lg:grid-cols-2" aria-label="Indikator pencatatan lead">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <p class="text-sm font-bold text-slate-900">K-02 · Isian form tercatat</p>
            <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ $recordedCount }} <span class="text-base font-medium text-slate-400">/ {{ $submissionCount }}</span></p>
            <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-label="Persentase isian form tersimpan" aria-valuenow="{{ $recordingPercent }}" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full rounded-full bg-blue-600" style="width: {{ $recordingPercent }}%"></div>
            </div>
            <p class="mt-2 text-xs text-slate-500">{{ $recordingPercent }}% · Jumlah leads di database dibanding jumlah isian form. Pada prototipe ini, keduanya dihitung dari record leads.</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <p class="text-sm font-bold text-slate-900">K-03 · Lead layak sudah dihubungi</p>
            <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ number_format($eligibleContactPercent, 1, ',', '.') }}<span class="text-lg">%</span></p>
            <p class="mt-1 text-sm text-slate-600">{{ $eligibleContactCount }} dari {{ $eligibleCount }} lead layak memiliki waktu kontak.</p>
            <p class="mt-2 text-xs text-slate-500">Lead layak: baru, valid, dan sudah dihubungi.</p>
        </article>
    </section>

    <section class="mt-7 grid gap-5 lg:grid-cols-2">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="daily-title">
            <div class="mb-5">
                <h2 id="daily-title" class="font-bold text-slate-900">Jumlah leads per hari</h2>
                <p class="mt-1 text-xs text-slate-500">7 hari terakhir berdasarkan waktu formulir masuk.</p>
            </div>
            <div class="space-y-3">
                @foreach ($dailyLeads as $day)
                    <div class="grid grid-cols-[42px_1fr_32px] items-center gap-3">
                        <span class="text-xs text-slate-500">{{ $day['label'] }}</span>
                        <div class="h-2.5 overflow-hidden rounded-full bg-slate-100" role="img" aria-label="{{ $day['count'] }} leads pada {{ $day['label'] }}">
                            <div class="h-full rounded-full bg-blue-600" style="width: {{ $day['count'] / $dailyMax * 100 }}%"></div>
                        </div>
                        <span class="text-right text-xs font-semibold text-slate-700">{{ $day['count'] }}</span>
                    </div>
                @endforeach
            </div>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="source-title">
            <div class="mb-5">
                <h2 id="source-title" class="font-bold text-slate-900">Jumlah leads per sumber iklan</h2>
                <p class="mt-1 text-xs text-slate-500">Seluruh sumber yang tercatat di database.</p>
            </div>
            <div class="space-y-3">
                @forelse ($sourceLeads as $source)
                    <div class="grid grid-cols-[minmax(90px,120px)_1fr_32px] items-center gap-3">
                        <span class="truncate text-xs text-slate-600">{{ $source['label'] }}</span>
                        <div class="h-2.5 overflow-hidden rounded-full bg-slate-100" role="img" aria-label="{{ $source['count'] }} leads dari {{ $source['label'] }}">
                            <div class="h-full rounded-full bg-indigo-500" style="width: {{ $source['count'] / $sourceMax * 100 }}%"></div>
                        </div>
                        <span class="text-right text-xs font-semibold text-slate-700">{{ $source['count'] }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada data sumber iklan.</p>
                @endforelse
            </div>
        </article>
    </section>
</x-app-layout>
