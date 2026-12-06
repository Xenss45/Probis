@extends('layouts.public')

@section('title', 'Informasi Teknik Informatika')

@section('content')
    <section class="landing-hero" aria-labelledby="landing-title">
        <div class="landing-copy">
            <span class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>Informasi penerimaan mahasiswa baru</span>
            <h1 id="landing-title">Punya rasa ingin tahu tentang <span class="headline-accent">teknologi?</span></h1>
            <p>
                Kenali Program Studi Teknik Informatika Universitas XY dan sampaikan minatmu. Staf Administrasi dapat menindaklanjuti untuk berbagi informasi.
            </p>
            <div class="landing-actions">
                <a class="landing-button" href="{{ route('leads.create') }}">
                    Minta informasi PMB
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4.2 10h11.6m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <a class="landing-text-link" href="#alur">Lihat alurnya</a>
            </div>
        </div>

        <div class="promo-visual" aria-label="Informasi Program Studi Teknik Informatika Universitas XY">
            <span class="promo-label"><span class="prototype-dot" aria-hidden="true"></span>Informasi program studi</span>
            <div>
                <span class="promo-symbol" aria-hidden="true">XY</span>
                <h2>Teknik<br>Informatika</h2>
                <p>Mulai percakapan tentang minat dan informasi penerimaanmu.</p>
            </div>
            <div class="promo-bottom">
                <span>Universitas XY · Informasi PMB</span>
                <span class="promo-arrow" aria-hidden="true">↗</span>
            </div>
        </div>
    </section>

    <section class="landing-section" aria-labelledby="info-title">
        <div class="landing-section-heading">
            <span class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>Langkah awal</span>
            <h2 id="info-title">Mulai dari bertanya</h2>
            <p>Formulir minat membantu tim administrasi memahami kebutuhan informasimu dan menghubungimu kembali.</p>
        </div>
        <div class="info-grid">
            <article class="info-card">
                <span class="info-icon" aria-hidden="true">
                    <svg viewBox="0 0 20 20" fill="none"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h9A1.5 1.5 0 0 1 16 5.5v9a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 4 14.5v-9ZM7 8h6M7 11h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                </span>
                <h3>Sampaikan minat</h3>
                <p>Isi kontak dan pilih program studi yang ingin kamu ketahui.</p>
            </article>
            <article class="info-card">
                <span class="info-icon" aria-hidden="true">
                    <svg viewBox="0 0 20 20" fill="none"><path d="M10 3.5a6.5 6.5 0 1 0 6.5 6.5M10 6v4l2.5 1.5M13.5 3.5H17V7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <h3>Ditinjau oleh staf</h3>
                <p>Staf Administrasi memeriksa kontak sebelum melakukan tindak lanjut.</p>
            </article>
            <article class="info-card">
                <span class="info-icon" aria-hidden="true">
                    <svg viewBox="0 0 20 20" fill="none"><path d="M3.5 5.5h13v9h-13v-9ZM4 6l6 5 6-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <h3>Dihubungi kembali</h3>
                <p>Tim akan menghubungimu untuk berbagi informasi sesuai minatmu.</p>
            </article>
        </div>
    </section>

    <section class="landing-section" id="alur" aria-labelledby="flow-title">
        <div class="landing-section-heading">
            <span class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>Proses sederhana</span>
            <h2 id="flow-title">Apa yang terjadi setelah kamu mengisi?</h2>
            <p>Ini adalah alur minat dan tindak lanjut awal, bukan proses pendaftaran mahasiswa resmi.</p>
        </div>
        <div class="steps-panel">
            <article class="step-item">
                <span class="step-number">01</span>
                <div><h3>Isi formulir minat</h3><p>Berikan nama dan kontak yang bisa digunakan untuk menghubungimu.</p></div>
            </article>
            <article class="step-item">
                <span class="step-number">02</span>
                <div><h3>Kontak diperiksa</h3><p>Staf memeriksa validitas dan kemungkinan duplikat.</p></div>
            </article>
            <article class="step-item">
                <span class="step-number">03</span>
                <div><h3>Staf menindaklanjuti</h3><p>Waktu dan hasil kontak dicatat oleh Staf Administrasi.</p></div>
            </article>
        </div>
    </section>

    <section class="landing-cta" aria-label="Ajakan mengisi formulir minat">
        <div>
            <h2>Ingin tahu lebih lanjut?</h2>
            <p>Tinggalkan kontakmu melalui formulir minat. Tim kami akan menindaklanjuti.</p>
        </div>
        <a class="landing-button" href="{{ route('leads.create') }}">
            Isi formulir minat
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4.2 10h11.6m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
    </section>
@endsection
