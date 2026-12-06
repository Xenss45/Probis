@extends('layouts.public')

@section('title', 'Terima kasih')

@section('content')
    <section class="thanks-wrap" aria-labelledby="thanks-title">
        <div class="thanks-card">
            <span class="thanks-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <h1 id="thanks-title">Terima kasih sudah mengisi!</h1>
            <p>Data minatmu sudah tercatat. Staf Administrasi Universitas XY akan meninjau informasi yang kamu kirim.</p>
            @if ($duplicate)
                <p class="thanks-status">Kontak ini sudah pernah tercatat dan ditandai untuk pemeriksaan agar tidak terjadi kontak ganda.</p>
            @else
                <p class="thanks-status">Simpan halaman ini sebagai konfirmasi bahwa formulirmu berhasil dikirim.</p>
            @endif
            <a class="back-link" href="{{ route('leads.create') }}">Kembali ke halaman awal</a>
        </div>
    </section>
@endsection
