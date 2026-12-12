<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    @include('partials.favicons')
    <title>Halaman Tidak Ditemukan (404) - Masjid Nurul Haqq</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
    <div class="site-shell error-shell">
        <div class="sticky-top-bar">
            <x-site-header />
        </div>

        <main id="main-content" class="error-main">
            <div class="site-container">
                <section class="error-card" aria-labelledby="error-title">
                    <span class="error-badge" aria-hidden="true">
                        <i class="fa-solid fa-compass" aria-hidden="true"></i>
                        <span>Galat 404</span>
                    </span>

                    <p class="error-code" aria-hidden="true">404</p>
                    <h1 id="error-title">Halaman tidak ditemukan</h1>
                    <p class="error-lead">
                        Maaf, alamat yang Anda tuju tidak tersedia atau mungkin sudah dipindahkan.
                        Silakan kembali ke Beranda atau pilih menu utama Masjid Nurul Haqq di bawah ini.
                    </p>

                    <div class="error-actions">
                        <a class="button button-dark" href="{{ route('home') }}">
                            <i class="fa-solid fa-house" aria-hidden="true"></i>
                            <span>Kembali ke Beranda</span>
                        </a>
                        <a class="button button-outline" href="{{ route('kontak') }}">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i>
                            <span>Hubungi Takmir</span>
                        </a>
                    </div>

                    <nav class="error-links" aria-label="Tautan cepat Masjid Nurul Haqq">
                        <a class="error-link-item" href="{{ route('profil') }}">
                            <span class="card-icon" aria-hidden="true"><i class="fa-solid fa-mosque" aria-hidden="true"></i></span>
                            <span>
                                <strong>Profil Masjid</strong>
                                <small>Visi, misi, sejarah &amp; takmir</small>
                            </span>
                        </a>
                        <a class="error-link-item" href="{{ route('jadwal') }}">
                            <span class="card-icon" aria-hidden="true"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i></span>
                            <span>
                                <strong>Jadwal &amp; Kegiatan</strong>
                                <small>Sholat, kajian &amp; agenda</small>
                            </span>
                        </a>
                        <a class="error-link-item" href="{{ route('tpq') }}">
                            <span class="card-icon" aria-hidden="true"><i class="fa-solid fa-book-quran" aria-hidden="true"></i></span>
                            <span>
                                <strong>Program TPQ</strong>
                                <small>Kelas mengaji &amp; pendaftaran</small>
                            </span>
                        </a>
                        <a class="error-link-item" href="{{ route('ziswaf') }}">
                            <span class="card-icon" aria-hidden="true"><i class="fa-solid fa-hand-holding-heart" aria-hidden="true"></i></span>
                            <span>
                                <strong>ZISWAF &amp; Donasi</strong>
                                <small>Rekening, QRIS &amp; laporan</small>
                            </span>
                        </a>
                    </nav>
                </section>
            </div>
        </main>

        <footer class="error-footer">
            <div class="site-container error-footer-inner">
                <span>© {{ date('Y') }} Yayasan Nurul Haqq · Griya Taman Asri, Tawangsari, Sidoarjo</span>
                <a href="{{ route('home') }}">masjidnurulhaqq.com</a>
            </div>
        </footer>
    </div>
</body>
</html>
