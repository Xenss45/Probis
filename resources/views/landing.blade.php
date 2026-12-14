@extends('layouts.public')

@section('title', 'Informasi Teknik Informatika')

@section('content')
    <section class="landing-hero" aria-labelledby="landing-title">
        <div class="landing-copy">
            <span class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>Informasi awal penerimaan mahasiswa baru</span>
            <h1 id="landing-title">Kenali Program Studi <span class="headline-accent">Teknik Informatika.</span></h1>
            <p>
                Halaman ini menyajikan informasi awal mengenai Program Studi Teknik Informatika Universitas XY. Calon mahasiswa dapat mengirim formulir minat; Staf Administrasi akan meninjau dan menindaklanjuti kontak Anda.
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
            <div class="promo-topline">
                <span class="promo-label"><span class="program-dot" aria-hidden="true"></span>Program Studi Teknik Informatika</span>
            </div>
            <div class="tech-illustration" aria-hidden="true">
                <div class="tech-circuit">
                    <span class="circuit-ring circuit-ring-outer"></span>
                    <span class="circuit-ring circuit-ring-inner"></span>
                    <span class="circuit-link circuit-link-left"></span>
                    <span class="circuit-link circuit-link-right"></span>
                    <span class="circuit-link circuit-link-top"></span>
                    <span class="circuit-link circuit-link-bottom"></span>
                    <span class="circuit-node circuit-node-one"></span>
                    <span class="circuit-node circuit-node-two"></span>
                    <span class="circuit-node circuit-node-three"></span>
                    <span class="circuit-node circuit-node-four"></span>
                    <span class="circuit-core">
                        <svg viewBox="0 0 64 64" fill="none">
                            <rect x="14" y="12" width="36" height="28" rx="4" stroke="currentColor" stroke-width="2.5"/>
                            <path d="M23 49h18m-9-9v9m-19-4h38l-4 5H17l-4-5Z" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="m25 22-4 4 4 4m14-8 4 4-4 4m-4-9-4 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </div>
            </div>
            <div class="promo-copy">
                <span class="promo-caption">INFORMASI PMB · UNIVERSITAS XY</span>
                <h2>Teknik Informatika</h2>
                <p>Informasi awal untuk calon mahasiswa Universitas XY.</p>
            </div>
        </div>
    </section>

    <section class="field-section" aria-labelledby="field-title">
        <div class="landing-section-heading">
            <span class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>Mengenal bidang studi</span>
            <h2 id="field-title">Mengenal bidang Teknik Informatika</h2>
            <p>Secara umum, bidang ini mempelajari cara merancang teknologi dan memecahkan masalah dengan komputer.</p>
        </div>
        <div class="field-cards">
            <article class="field-card">
                <span class="field-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><rect x="3.5" y="4.5" width="17" height="15" rx="2.5" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 9h17M8 6.8h.1m3 0h.1m-4.3 6 2.5 2-2.5 2m4.5 0h3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <h3>Aplikasi dan perangkat lunak</h3>
                <p>Mengenal proses merancang dan membangun aplikasi yang membantu kebutuhan sehari-hari.</p>
            </article>
            <article class="field-card">
                <span class="field-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M4 19.5h16M6.5 16V11m5 5V5m5 11v-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="6.5" cy="8" r="1.5" stroke="currentColor" stroke-width="1.6"/><circle cx="16.5" cy="5.5" r="1.5" stroke="currentColor" stroke-width="1.6"/></svg>
                </span>
                <h3>Data dan informasi</h3>
                <p>Memahami cara mengolah data agar menjadi informasi yang berguna untuk mengambil keputusan.</p>
            </article>
            <article class="field-card">
                <span class="field-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="5" r="2.2" stroke="currentColor" stroke-width="1.7"/><circle cx="5" cy="18" r="2.2" stroke="currentColor" stroke-width="1.7"/><circle cx="19" cy="18" r="2.2" stroke="currentColor" stroke-width="1.7"/><path d="m10.9 6.9-4.8 9m7-9 4.8 9M7.3 18h9.4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                </span>
                <h3>Sistem dan jaringan</h3>
                <p>Mengenal bagaimana komputer, perangkat, dan jaringan saling terhubung untuk bertukar informasi.</p>
            </article>
        </div>
        <p class="field-note">Gambaran ini bersifat umum. Untuk rincian kurikulum dan informasi penerimaan, silakan menghubungi Staf Administrasi.</p>
    </section>

    <section class="landing-section" id="alur" aria-labelledby="flow-title">
        <div class="landing-section-heading">
            <span class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>Proses sederhana</span>
            <h2 id="flow-title">Bagaimana alurnya?</h2>
            <p>Formulir minat digunakan untuk meminta informasi awal dan bukan merupakan pendaftaran mahasiswa.</p>
        </div>
        <div class="steps-panel">
            <article class="step-item">
                <div class="step-top"><span class="step-number">01</span><span class="step-kicker">MINAT</span></div>
                <div><h3>Sampaikan minat</h3><p>Isi formulir dengan kontak dan program studi yang ingin Anda ketahui.</p></div>
            </article>
            <article class="step-item">
                <div class="step-top"><span class="step-number">02</span><span class="step-kicker">PEMERIKSAAN</span></div>
                <div><h3>Kontak ditinjau</h3><p>Staf Administrasi memeriksa validitas kontak dan kemungkinan duplikasi.</p></div>
            </article>
            <article class="step-item">
                <div class="step-top"><span class="step-number">03</span><span class="step-kicker">TINDAK LANJUT</span></div>
                <div><h3>Dihubungi kembali</h3><p>Staf akan menyampaikan informasi dan mencatat tindak lanjut.</p></div>
            </article>
        </div>
    </section>

    <section class="faq-section" aria-labelledby="faq-title">
        <div class="landing-section-heading">
            <span class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>Informasi tambahan</span>
            <h2 id="faq-title">Pertanyaan yang sering diajukan</h2>
        </div>
        <div class="faq-list">
            <details class="faq-item">
                <summary>Apakah formulir minat ini merupakan pendaftaran mahasiswa?</summary>
                <div class="faq-answer">
                    <p>Tidak. Formulir ini digunakan untuk menyampaikan minat dan meminta informasi awal penerimaan mahasiswa baru.</p>
                </div>
            </details>
            <details class="faq-item">
                <summary>Informasi apa yang tersedia di sini?</summary>
                <div class="faq-answer">
                    <p>Halaman ini menyajikan gambaran umum tentang Teknik Informatika dan formulir untuk meminta informasi awal PMB. Rincian kurikulum, biaya, dan jadwal dapat ditanyakan langsung kepada Staf Administrasi.</p>
                </div>
            </details>
            <details class="faq-item">
                <summary>Apa yang terjadi setelah formulir dikirim?</summary>
                <div class="faq-answer">
                    <p>Staf Administrasi akan meninjau validitas kontak Anda. Jika valid, staf akan menindaklanjuti melalui kontak yang diberikan. Pengiriman formulir tidak berarti Anda telah terdaftar.</p>
                </div>
            </details>
        </div>
    </section>

    <section class="landing-cta" aria-label="Ajakan mengisi formulir minat">
        <div>
            <h2>Ingin tahu lebih lanjut?</h2>
            <p>Sampaikan minat melalui formulir. Staf Administrasi akan menindaklanjuti kontak Anda.</p>
        </div>
        <a class="landing-button" href="{{ route('leads.create') }}">
            Isi formulir minat
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4.2 10h11.6m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
    </section>
@endsection
