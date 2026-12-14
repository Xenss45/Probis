<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-blue-700">Area admin</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Daftar leads</h1>
                <p class="mt-1 text-base text-slate-500">Tinjau kontak dan lanjutkan tindak lanjut sesuai status.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">Lihat rekap →</a>
        </div>
    </x-slot>

    @php
        $statusLabels = [
            'baru' => 'Baru',
            'valid' => 'Valid',
            'tidak_valid' => 'Tidak valid',
            'duplikat' => 'Duplikat',
            'diarsipkan' => 'Diarsipkan',
            'sudah_dihubungi' => 'Sudah dihubungi',
        ];
        $statusClasses = [
            'baru' => 'bg-sky-50 text-sky-700 ring-sky-200',
            'valid' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'tidak_valid' => 'bg-rose-50 text-rose-700 ring-rose-200',
            'duplikat' => 'bg-amber-50 text-amber-800 ring-amber-200',
            'diarsipkan' => 'bg-slate-100 text-slate-600 ring-slate-200',
            'sudah_dihubungi' => 'bg-violet-50 text-violet-700 ring-violet-200',
        ];
    @endphp

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <form method="GET" action="{{ route('admin.leads.index') }}" class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row">
            <label class="sr-only" for="q">Cari nama atau nomor HP</label>
            <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" type="search" placeholder="Cari nama atau nomor HP…" class="min-h-11 flex-1 rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
            <label class="sr-only" for="status">Filter status</label>
            <select id="status" name="status" class="min-h-11 rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">
                <option value="">Semua status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $statusLabels[$status] }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Terapkan</button>
            @if (!empty($filters))
                <a href="{{ route('admin.leads.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">Reset</a>
            @endif
        </form>

        <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-2.5 text-sm text-slate-500">
            <span>{{ $leads->total() }} leads ditemukan</span>
            <span>Urutan: terbaru</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-base">
                <thead class="bg-slate-50 text-sm font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th scope="col" class="whitespace-nowrap px-4 py-3">ID</th>
                        <th scope="col" class="min-w-52 px-4 py-3">Nama</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3">Nomor HP</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3">Waktu form</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3">Status</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3">Waktu dihubungi</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3">Selisih</th>
                        <th scope="col" class="px-4 py-3"><span class="sr-only">Tindakan</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($leads as $lead)
                        <tr class="hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-500">#{{ $lead->id }}</td>
                            <td class="px-4 py-3.5">
                                <span class="block font-semibold text-slate-900">{{ $lead->name }}</span>
                                <span class="mt-0.5 block text-sm text-slate-500">{{ $lead->prodi }} · {{ $lead->source }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-700">{{ $lead->phone }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">{{ $lead->created_at->format('d/m/Y H:i') }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClasses[$lead->status] ?? 'bg-slate-100 text-slate-600 ring-slate-200' }}">{{ $statusLabels[$lead->status] ?? $lead->status }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">{{ $lead->contacted_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">{{ $lead->response_minutes !== null ? $lead->response_minutes.' menit' : '—' }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                <a href="{{ route('admin.leads.show', $lead) }}" class="font-semibold text-blue-700 hover:text-blue-900">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-12 text-center text-sm text-slate-500">Belum ada leads yang sesuai pencarian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($leads->hasPages())
            <nav class="flex items-center justify-between border-t border-slate-200 px-4 py-4 text-sm" aria-label="Navigasi halaman leads">
                @if ($leads->onFirstPage())
                    <span class="text-slate-400">← Sebelumnya</span>
                @else
                    <a href="{{ $leads->previousPageUrl() }}" class="font-medium text-blue-700 hover:text-blue-900">← Sebelumnya</a>
                @endif
                <span class="text-slate-500">Halaman {{ $leads->currentPage() }} dari {{ $leads->lastPage() }}</span>
                @if ($leads->hasMorePages())
                    <a href="{{ $leads->nextPageUrl() }}" class="font-medium text-blue-700 hover:text-blue-900">Berikutnya →</a>
                @else
                    <span class="text-slate-400">Berikutnya →</span>
                @endif
            </nav>
        @endif
    </section>
</x-app-layout>
