@extends('layouts.public')

@section('title', 'Formulir minat PMB')

@section('content')
    <div class="hero-grid">
        <section class="intro" aria-labelledby="page-title">
            <span class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>Penerimaan mahasiswa baru</span>
            <h1 id="page-title">Mulai langkahmu di <span class="headline-accent">Universitas XY.</span></h1>
            <p class="intro-copy">
                Tertarik dengan Teknik Informatika? Tinggalkan kontakmu, dan tim administrasi kami akan menghubungimu untuk berbagi informasi.
            </p>
            <ul class="benefit-list" aria-label="Informasi pengisian formulir">
                <li class="benefit">
                    <span class="benefit-icon" aria-hidden="true"><svg viewBox="0 0 16 16" fill="none"><path d="m3.5 8 3 3 6-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    Hanya perlu sekitar 1 menit
                </li>
                <li class="benefit">
                    <span class="benefit-icon" aria-hidden="true"><svg viewBox="0 0 16 16" fill="none"><path d="m3.5 8 3 3 6-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    Tim kami akan menghubungimu
                </li>
                <li class="benefit">
                    <span class="benefit-icon" aria-hidden="true"><svg viewBox="0 0 16 16" fill="none"><path d="m3.5 8 3 3 6-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    Data hanya untuk keperluan informasi PMB
                </li>
            </ul>
        </section>

        <section class="form-card" aria-labelledby="form-title">
            <span class="form-kicker">FORMULIR / MINAT / 01</span>
            <h2 class="form-heading" id="form-title">Formulir minat</h2>
            <p class="form-subtitle">Isi data berikut agar kami bisa menghubungimu.</p>

            @if ($errors->any())
                <div class="error-summary" role="alert" tabindex="-1">
                    Mohon periksa kembali data yang kamu masukkan.
                </div>
            @endif

            <form method="POST" action="{{ route('leads.store') }}">
                @csrf

                <div class="field">
                    <label class="field-label" for="name">Nama lengkap <span class="required" aria-hidden="true">*</span></label>
                    <input class="control" id="name" name="name" type="text" autocomplete="name" value="{{ old('name') }}" placeholder="Contoh: Nadia Putri" required maxlength="120" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @error('name')<p class="field-error" id="name-error">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label class="field-label" for="phone">Nomor HP / WhatsApp <span class="required" aria-hidden="true">*</span></label>
                    <input class="control" id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" value="{{ old('phone') }}" placeholder="08xx xxxx xxxx" required @error('phone') aria-invalid="true" aria-describedby="phone-error phone-hint" @enderror>
                    <p class="field-hint" id="phone-hint">Contoh: 081234567890 atau +6281234567890</p>
                    @error('phone')<p class="field-error" id="phone-error">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label class="field-label" for="email">Alamat email <span class="required" aria-hidden="true">*</span></label>
                    <input class="control" id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" placeholder="nama@email.com" required maxlength="255" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')<p class="field-error" id="email-error">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label class="field-label" for="prodi">Program studi <span class="required" aria-hidden="true">*</span></label>
                    <select class="control" id="prodi" name="prodi" required @error('prodi') aria-invalid="true" aria-describedby="prodi-error" @enderror>
                        <option value="">Pilih program studi</option>
                        <option value="Teknik Informatika" @selected(old('prodi') === 'Teknik Informatika')>Teknik Informatika</option>
                    </select>
                    @error('prodi')<p class="field-error" id="prodi-error">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label class="field-label" for="source">Tahu informasi ini dari mana? <span class="required" aria-hidden="true">*</span></label>
                    <select class="control" id="source" name="source" required @error('source') aria-invalid="true" aria-describedby="source-error" @enderror>
                        <option value="">Pilih sumber informasi</option>
                        @foreach ($sources as $option)
                            <option value="{{ $option }}" @selected(old('source', $selectedSource) === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                    @error('source')<p class="field-error" id="source-error">{{ $message }}</p>@enderror
                </div>

                <button class="submit-button" type="submit">
                    Kirim data minat
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4.2 10h11.6m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <p class="form-note">
                    <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M5 7V5a3 3 0 0 1 6 0v2m-7 0h8a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                    Dengan mengirim formulir, kamu setuju dihubungi oleh Staf Administrasi terkait informasi PMB.
                </p>
            </form>
        </section>
    </div>

    @if ($submissionResult)
        @php($duplicate = $submissionResult['duplicate'])
        <dialog class="success-dialog" id="submission-dialog" aria-labelledby="submission-title" aria-describedby="submission-description">
            <div class="success-dialog-shell">
                <div class="success-dialog-top">
                    <span class="success-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <form method="dialog">
                        <button class="success-close" type="submit" aria-label="Tutup konfirmasi">×</button>
                    </form>
                </div>

                <h2 class="success-title" id="submission-title">{{ $duplicate ? 'Data minat sudah tercatat' : 'Data minat berhasil dikirim' }}</h2>
                <p class="success-description" id="submission-description">
                    @if ($duplicate)
                        Kontak ini sudah tercatat sebelumnya. Staf akan meninjau data agar tidak terjadi kontak ganda.
                    @else
                        Data minatmu sudah masuk. Staf Administrasi Universitas XY akan meninjau dan menghubungimu.
                    @endif
                </p>

                <div class="success-actions">
                    <form method="dialog">
                        <button class="success-done" type="submit" autofocus>Tutup</button>
                    </form>
                </div>
            </div>
        </dialog>
        <script>
            (() => {
                const dialog = document.getElementById('submission-dialog');
                if (!(dialog instanceof HTMLDialogElement)) return;

                dialog.showModal();
                dialog.addEventListener('click', (event) => {
                    if (event.target === dialog) dialog.close();
                });
                dialog.addEventListener('close', () => {
                    document.querySelector('.submit-button')?.focus();
                });
            })();
        </script>
    @endif
@endsection
