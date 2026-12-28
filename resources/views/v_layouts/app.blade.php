<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Portal resmi DPRD Tangerang Selatan - Informasi berita, anggota dewan, dan dokumen legislasi')">
    <meta name="keywords" content="@yield('meta_keywords', 'DPRD Tangerang Selatan, parlemen, legislasi, anggota dewan, berita dpr')">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="@yield('title', 'Portal Parlemen') - DPRD Tangerang Selatan">
    <meta property="og:description" content="@yield('meta_description', 'Portal resmi DPRD Tangerang Selatan - Informasi berita, anggota dewan, dan dokumen legislasi')">
    <title>@yield('title', 'Portal Parlemen') - DPRD Tangerang Selatan</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Main Stylesheet -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @endif
    
    @stack('styles')
</head>
<body>
    <!-- Header -->
    <header class="header">
        <!-- Header Top -->
        <div class="header-top">
            <div class="container">
                <div class="header-top-inner">
                    <div class="header-top-group">
                        <span class="header-top-item">
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i> Kota Tangerang Selatan
                        </span>
                        <a href="{{ route('kontak') }}" class="header-top-item">
                            <i class="fas fa-phone-alt" aria-hidden="true"></i> (021) 7562233
                        </a>
                        <a href="{{ route('media.tv') }}" class="header-top-item">
                            <i class="fas fa-tv" aria-hidden="true"></i> TV Parlemen
                        </a>
                    </div>
                    <div class="header-top-date">
                        <span class="header-top-item">
                            <i class="far fa-calendar-alt" aria-hidden="true"></i> {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Header Main -->
        <div class="header-main">
            <div class="container">
                <div class="header-content">
                    <!-- Logo -->
                    <a href="{{ route('beranda') }}" class="logo">
                        <img src="{{ asset('images/Logo.png') }}" alt="Logo DPRD Kota Tangerang Selatan">
                        <div class="logo-text">
                            <h1>DPRD Tangerang Selatan</h1>
                            <p>Kota Tangerang Selatan</p>
                        </div>
                    </a>
                    
                    <!-- Navigation -->
                    <nav class="nav-main" aria-label="Navigasi Utama">
                        <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle Navigation" aria-controls="navMenu">
                            <i class="fas fa-bars" aria-hidden="true"></i>
                        </button>
                        
                        <ul class="nav-menu" id="navMenu">
                            <li class="nav-item">
                                <a href="{{ route('beranda') }}" class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>
                            </li>
                            <li class="nav-item has-dropdown" id="tentangMenuItem">
                                <a href="{{ route('tentang.profil') }}"
                                   class="nav-link nav-link-dropdown {{ request()->routeIs('tentang.*') ? 'active' : '' }}"
                                   aria-haspopup="true"
                                   aria-expanded="false"
                                   id="tentangMenuToggle">
                                    <span>Tentang</span>
                                    <i class="fas fa-chevron-down nav-chevron" aria-hidden="true"></i>
                                </a>
                                <div class="mega-menu" role="region" aria-label="Submenu Tentang DPRD">
                                    <div class="mega-menu-header">Tentang &amp; Profil Lembaga</div>
                                    <div class="mega-menu-grid">
                                        <a href="{{ route('tentang.profil') }}" class="mega-menu-item {{ request()->routeIs('tentang.profil') ? 'active' : '' }}">
                                            <span class="mega-menu-icon"><i class="fas fa-landmark" aria-hidden="true"></i></span>
                                            <span>
                                                <span class="mega-menu-title">Profil Lembaga</span>
                                                <span class="mega-menu-desc">Visi, misi, tugas, fungsi, hak, kewajiban, dan pimpinan dewan</span>
                                            </span>
                                        </a>
                                        <a href="{{ route('anggota.index') }}" class="mega-menu-item {{ request()->routeIs('anggota.*') ? 'active' : '' }}">
                                            <span class="mega-menu-icon"><i class="fas fa-users" aria-hidden="true"></i></span>
                                            <span>
                                                <span class="mega-menu-title">Informasi Anggota</span>
                                                <span class="mega-menu-desc">Daftar profil anggota dewan, fraksi, komisi, dan dapil</span>
                                            </span>
                                        </a>
                                        <a href="{{ route('tentang.alat-kelengkapan') }}" class="mega-menu-item {{ request()->routeIs('tentang.alat-kelengkapan') ? 'active' : '' }}">
                                            <span class="mega-menu-icon"><i class="fas fa-sitemap" aria-hidden="true"></i></span>
                                            <span>
                                                <span class="mega-menu-title">Alat Kelengkapan (AKD)</span>
                                                <span class="mega-menu-desc">Susunan fraksi, Komisi I–IV, dan badan-badan pendukung dewan</span>
                                            </span>
                                        </a>
                                        <a href="{{ route('tentang.sejarah') }}" class="mega-menu-item {{ request()->routeIs('tentang.sejarah') ? 'active' : '' }}">
                                            <span class="mega-menu-icon"><i class="fas fa-history" aria-hidden="true"></i></span>
                                            <span>
                                                <span class="mega-menu-title">Sejarah DPRD</span>
                                                <span class="mega-menu-desc">Tonggak sejarah pembentukan lembaga, periode, dan dasar hukum</span>
                                            </span>
                                        </a>
                                        <a href="{{ route('tentang.sekretariat') }}" class="mega-menu-item {{ request()->routeIs('tentang.sekretariat') ? 'active' : '' }}">
                                            <span class="mega-menu-icon"><i class="fas fa-building" aria-hidden="true"></i></span>
                                            <span>
                                                <span class="mega-menu-title">Sekretariat Jenderal</span>
                                                <span class="mega-menu-desc">Struktur organisasi, tugas pokok, dan layanan kesekretariatan</span>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </li>
                            <li class="nav-item has-dropdown" id="kegiatanMenuItem">
                                <a href="{{ route('kegiatan.agenda') }}"
                                   class="nav-link nav-link-dropdown {{ request()->routeIs('kegiatan.*') ? 'active' : '' }}"
                                   aria-haspopup="true"
                                   aria-expanded="false"
                                   id="kegiatanMenuToggle">
                                    <span>Kegiatan</span>
                                    <i class="fas fa-chevron-down nav-chevron" aria-hidden="true"></i>
                                </a>
                                <div class="mega-menu" role="region" aria-label="Submenu Kegiatan DPRD">
                                    <div class="mega-menu-header">Kegiatan &amp; Tugas Fungsi DPRD</div>
                                    <div class="mega-menu-grid">
                                        <a href="{{ route('kegiatan.agenda') }}" class="mega-menu-item {{ request()->routeIs('kegiatan.agenda') ? 'active' : '' }}">
                                            <span class="mega-menu-icon"><i class="fas fa-calendar-alt" aria-hidden="true"></i></span>
                                            <span>
                                                <span class="mega-menu-title">Agenda &amp; Jadwal Sidang</span>
                                                <span class="mega-menu-desc">Jadwal sidang paripurna, rapat komisi, RDP, dan kegiatan dewan</span>
                                            </span>
                                        </a>
                                        <a href="{{ route('kegiatan.legislasi') }}" class="mega-menu-item {{ request()->routeIs('kegiatan.legislasi') ? 'active' : '' }}">
                                            <span class="mega-menu-icon"><i class="fas fa-file-contract" aria-hidden="true"></i></span>
                                            <span>
                                                <span class="mega-menu-title">Fungsi Legislasi</span>
                                                <span class="mega-menu-desc">Pemantauan Raperda, Prolegda, dan produk hukum daerah</span>
                                            </span>
                                        </a>
                                        <a href="{{ route('kegiatan.anggaran') }}" class="mega-menu-item {{ request()->routeIs('kegiatan.anggaran') ? 'active' : '' }}">
                                            <span class="mega-menu-icon"><i class="fas fa-coins" aria-hidden="true"></i></span>
                                            <span>
                                                <span class="mega-menu-title">Fungsi Anggaran</span>
                                                <span class="mega-menu-desc">Pembahasan APBD, prioritas belanja daerah, dan akuntabilitas fiskal</span>
                                            </span>
                                        </a>
                                        <a href="{{ route('kegiatan.pengawasan') }}" class="mega-menu-item {{ request()->routeIs('kegiatan.pengawasan') ? 'active' : '' }}">
                                            <span class="mega-menu-icon"><i class="fas fa-search" aria-hidden="true"></i></span>
                                            <span>
                                                <span class="mega-menu-title">Fungsi Pengawasan</span>
                                                <span class="mega-menu-desc">Rapat dengar pendapat dan pengawasan pelaksanaan Perda</span>
                                            </span>
                                        </a>
                                        <a href="{{ route('kegiatan.diplomasi') }}" class="mega-menu-item {{ request()->routeIs('kegiatan.diplomasi') ? 'active' : '' }}">
                                            <span class="mega-menu-icon"><i class="fas fa-handshake" aria-hidden="true"></i></span>
                                            <span>
                                                <span class="mega-menu-title">Diplomasi Parlemen</span>
                                                <span class="mega-menu-desc">Kerja sama antarlembaga, kunjungan kerja, dan kemitraan daerah</span>
                                            </span>
                                        </a>
                                        <a href="{{ route('berita.index') }}" class="mega-menu-item {{ request()->routeIs('berita.*') ? 'active' : '' }}">
                                            <span class="mega-menu-icon"><i class="fas fa-newspaper" aria-hidden="true"></i></span>
                                            <span>
                                                <span class="mega-menu-title">Berita &amp; Liputan</span>
                                                <span class="mega-menu-desc">Berita terkini, TV Parlemen, dan dokumentasi kegiatan DPRD</span>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('anggota.index') }}" class="nav-link {{ request()->routeIs('anggota.*') ? 'active' : '' }}">Anggota</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('berita.index') }}" class="nav-link {{ request()->routeIs('berita.*') ? 'active' : '' }}">Berita</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('dokumen.index') }}" class="nav-link {{ request()->routeIs('dokumen.*') ? 'active' : '' }}">Dokumen</a>
                            </li>
                            <li class="nav-mobile-search">
                                <form action="{{ route('search') }}" method="GET" class="search-box">
                                    <input type="text" name="q" class="search-input" placeholder="Cari informasi..." value="{{ request('q') }}">
                                    <button type="submit" class="search-btn" aria-label="Cari">
                                        <i class="fas fa-search" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </li>
                        </ul>
                        
                        <!-- Search Box (Desktop) -->
                        <form action="{{ route('search') }}" method="GET" class="search-box nav-desktop-search">
                            <input type="text" name="q" class="search-input" placeholder="Cari... ( / )" value="{{ request('q') }}">
                            <button type="submit" class="search-btn" aria-label="Cari">
                                <i class="fas fa-search" aria-hidden="true"></i>
                            </button>
                        </form>
                    </nav>
                </div>
            </div>
        </div>
        <div class="scroll-progress-bar" id="scrollProgressBar" aria-hidden="true"></div>
    </header>
    <div class="nav-backdrop" id="navBackdrop" aria-hidden="true"></div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <!-- About Section -->
                <div class="footer-section">
                    <div class="footer-brand">
                        <img src="{{ asset('images/Logo.png') }}" alt="Logo DPRD Kota Tangerang Selatan">
                        <div>
                            <h3>DPRD Tangerang Selatan</h3>
                            <span>Kota Tangerang Selatan</span>
                        </div>
                    </div>
                    <p>Lembaga perwakilan rakyat daerah yang menjalankan fungsi legislasi, anggaran, dan pengawasan secara transparan demi kemajuan Kota Tangerang Selatan.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/share/1J4U6PB2gA/" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Facebook">
                            <i class="fab fa-facebook-f" aria-hidden="true"></i>
                        </a>
                        <a href="https://x.com/dprdtangselkota" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Twitter">
                            <i class="fab fa-twitter" aria-hidden="true"></i>
                        </a>
                        <a href="https://instagram.com/dprdtangselkota" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Instagram">
                            <i class="fab fa-instagram" aria-hidden="true"></i>
                        </a>
                        <a href="https://youtube.com/@dprdtangerangselatan" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="YouTube">
                            <i class="fab fa-youtube" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Contact Section -->
                <div class="footer-section">
                    <h3>Kontak</h3>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                            <span>Jl. Raya Serpong No.1, Setu, Kec. Setu, Kota Tangerang Selatan, Banten 15314</span>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt" aria-hidden="true"></i>
                            <span>(021) 7562233</span>
                        </li>
                        <li>
                            <i class="fas fa-envelope" aria-hidden="true"></i>
                            <a href="mailto:sekretariat@dprd-tangsel.go.id">sekretariat@dprd-tangsel.go.id</a>
                        </li>
                    </ul>
                </div>
                
                <!-- Quick Links -->
                <div class="footer-section">
                    <h3>Tautan Cepat</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('tentang.profil') }}">Profil DPRD</a></li>
                        <li><a href="{{ route('tentang.alat-kelengkapan') }}">Alat Kelengkapan</a></li>
                        <li><a href="{{ route('kegiatan.agenda') }}">Agenda Sidang</a></li>
                        <li><a href="{{ route('anggota.index') }}">Anggota Dewan</a></li>
                        <li><a href="{{ route('berita.index') }}">Berita Terkini</a></li>
                        <li><a href="{{ route('dokumen.jdih') }}">JDIH</a></li>
                    </ul>
                </div>
                
                <!-- Service Hours Section -->
                <div class="footer-section">
                    <h3>Jam Layanan</h3>
                    <div class="footer-hours">
                        <div class="footer-hours-row">
                            <span>Senin – Kamis</span>
                            <span>08.00 – 16.00 WIB</span>
                        </div>
                        <div class="footer-hours-row">
                            <span>Jumat</span>
                            <span>08.00 – 16.30 WIB</span>
                        </div>
                        <div class="footer-hours-row">
                            <span>Sabtu – Minggu</span>
                            <span>Tutup</span>
                        </div>
                    </div>
                    <p style="margin-top: 1rem; font-size: 0.8rem;">
                        <a href="{{ route('media.tv') }}" style="display: inline-flex; align-items: center; gap: 0.45rem; color: var(--accent-light); font-weight: 600;">
                            <i class="fas fa-tv" aria-hidden="true"></i> Kunjungi TV Parlemen
                        </a>
                    </p>
                </div>
            </div>
            
            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Dewan Perwakilan Rakyat Daerah Kota Tangerang Selatan. Hak Cipta Dilindungi.</p>
                <p>Portal Informasi Resmi DPRD Tangsel</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button type="button" class="back-to-top" id="backToTopBtn" aria-label="Kembali ke atas" title="Kembali ke atas">
        <i class="fas fa-arrow-up" aria-hidden="true"></i>
    </button>

    <!-- Scripts -->
    <script src="{{ asset('js/portal.js') }}" defer></script>
    
    @stack('scripts')
</body>
</html>