<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <a href="{{ route('admin.leads.index') }}" class="text-sm font-medium text-blue-700 hover:text-blue-900">← Kembali ke daftar leads</a>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">Detail lead #{{ $lead->id }}</h1>
            </div>
            <span class="rounded-full bg-slate-100 px-3 py-1.5 text-sm font-semibold text-slate-700">{{ str_replace('_', ' ', ucfirst($lead->status)) }}</span>
        </div>
    </x-slot>

    <div class="grid gap-4 lg:grid-cols-[minmax(0,1.3fr)_minmax(280px,.7fr)]">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="data-lead">
            <h2 id="data-lead" class="text-lg font-bold text-slate-900">Informasi calon mahasiswa</h2>
            <dl class="mt-4 grid gap-x-5 gap-y-4 sm:grid-cols-2">
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Nama</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ $lead->name }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Nomor HP</dt><dd class="mt-1 text-base font-semibold text-slate-900">{{ $lead->phone }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Email</dt><dd class="mt-1 break-all text-base font-medium text-slate-800">{{ $lead->email }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Program studi</dt><dd class="mt-1 text-base font-medium text-slate-800">{{ $lead->prodi }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Sumber iklan</dt><dd class="mt-1 text-base font-medium text-slate-800">{{ $lead->source }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Waktu form diisi</dt><dd class="mt-1 text-base font-medium text-slate-800">{{ $lead->created_at->format('d/m/Y H:i') }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Waktu dihubungi</dt><dd class="mt-1 text-base font-medium text-slate-800">{{ $lead->contacted_at?->format('d/m/Y H:i') ?? 'Belum dihubungi' }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Waktu respons</dt><dd class="mt-1 text-base font-medium text-slate-800">{{ $lead->response_minutes !== null ? $lead->response_minutes.' menit' : 'Belum tercatat' }}</dd></div>
                @if ($lead->contacted_by)
                    <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Dihubungi oleh</dt><dd class="mt-1 text-base font-medium text-slate-800">{{ $lead->contactedBy?->name ?? 'Pengguna tidak tersedia' }}</dd></div>
                @endif
                @if ($lead->note)
                    <div class="sm:col-span-2"><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Catatan kontak</dt><dd class="mt-1 whitespace-pre-line text-slate-800">{{ $lead->note }}</dd></div>
                @endif
            </dl>
        </section>

        <aside class="space-y-4">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm" aria-labelledby="tindakan-title">
                <h2 id="tindakan-title" class="text-lg font-bold text-slate-900">Tindakan</h2>
                <div class="mt-4 space-y-3">
                    @if ($lead->status === 'baru')
                        <form method="POST" action="{{ route('admin.leads.valid', $lead) }}">
                            @csrf
                            <button type="submit" class="w-full rounded-lg bg-emerald-700 px-4 py-3 text-sm font-semibold text-white hover:bg-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">Valid</button>
                        </form>
                        <form method="POST" action="{{ route('admin.leads.invalid', $lead) }}">
                            @csrf
                            <button type="submit" class="w-full rounded-lg border border-rose-200 bg-white px-4 py-3 text-sm font-semibold text-rose-700 hover:bg-rose-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-700">Tidak valid</button>
                        </form>
                    @elseif ($lead->status === 'valid')
                        <form method="POST" action="{{ route('admin.leads.contact', $lead) }}" class="space-y-3">
                            @csrf
                            <label for="note" class="block text-sm font-medium text-slate-700">Catatan singkat setelah menghubungi</label>
                            <textarea id="note" name="note" rows="3" maxlength="500" required placeholder="Contoh: Sudah dihubungi, meminta info biaya kuliah." class="block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600">{{ old('note') }}</textarea>
                            @error('note')<p class="text-sm text-rose-700">{{ $message }}</p>@enderror
                            <button type="submit" class="w-full rounded-lg bg-blue-700 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Hubungi dan catat waktu</button>
                        </form>
                    @elseif (in_array($lead->status, ['duplikat', 'tidak_valid'], true))
                        <form method="POST" action="{{ route('admin.leads.archive', $lead) }}">
                            @csrf
                            <button type="submit" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Arsipkan</button>
                        </form>
                    @elseif ($lead->status === 'sudah_dihubungi')
                        <p class="rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800">Kontak dan waktu respons sudah tercatat.</p>
                    @elseif ($lead->status === 'diarsipkan')
                        <p class="rounded-lg bg-slate-100 px-4 py-3 text-sm text-slate-600">Lead ini sudah diarsipkan.</p>
                    @endif
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm" aria-labelledby="riwayat-title">
                <h2 id="riwayat-title" class="text-lg font-bold text-slate-900">Riwayat status</h2>
                <ol class="mt-4 space-y-4">
                    @forelse ($lead->statusLogs as $log)
                        <li class="relative border-l border-slate-200 pl-4">
                            <span class="absolute -left-1 top-1 h-2 w-2 rounded-full bg-blue-600"></span>
                            <p class="text-sm font-semibold text-slate-800">
                                {{ $log->from_status ? str_replace('_', ' ', ucfirst($log->from_status)).' → ' : '' }}{{ str_replace('_', ' ', ucfirst($log->to_status)) }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">{{ $log->user?->name ?? 'Sistem' }} · {{ $log->created_at->format('d/m/Y H:i') }}</p>
                        </li>
                    @empty
                        <li class="text-sm text-slate-500">Belum ada riwayat.</li>
                    @endforelse
                </ol>
            </section>
        </aside>
    </div>
</x-app-layout>
