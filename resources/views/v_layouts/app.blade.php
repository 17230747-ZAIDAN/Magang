<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Portal resmi DPRD Tangerang Selatan - Informasi berita, anggota dewan, dokumen legislasi, dan aspirasi masyarakat')">
    <meta name="keywords" content="@yield('meta_keywords', 'DPRD Tangerang Selatan, parlemen, legislasi, anggota dewan, berita dpr')">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="@yield('title', 'Portal Parlemen') - DPRD Tangerang Selatan">
    <meta property="og:description" content="@yield('meta_description', 'Portal resmi DPRD Tangerang Selatan - Informasi berita, anggota dewan, dokumen legislasi, dan aspirasi masyarakat')">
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
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
                    <div style="display: flex; align-items: center; gap: 1.5rem; font-size: 0.825rem;">
                        <span><i class="fas fa-map-marker-alt" style="color: var(--accent);"></i> Kota Tangerang Selatan</span>
                        <a href="{{ route('kontak') }}" style="display: inline-flex; align-items: center; gap: 0.35rem;">
                            <i class="fas fa-phone-alt" style="color: var(--accent);"></i> (021) 7562233
                        </a>
                        <a href="{{ route('media.tv') }}" style="display: inline-flex; align-items: center; gap: 0.35rem;">
                            <i class="fas fa-tv" style="color: var(--accent);"></i> TV Parlemen
                        </a>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem; font-size: 0.8rem;">
                        <span style="opacity: 0.9;"><i class="far fa-calendar-alt"></i> {{ now()->translatedFormat('l, d F Y') }}</span>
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
                            <h1>DPRD KOTA TANGERANG SELATAN</h1>
                            <p>Dewan Perwakilan Rakyat Daerah Kota Tangerang Selatan</p>
                        </div>
                    </a>
                    
                    <!-- Navigation -->
                    <nav class="nav-main">
                        <button class="menu-toggle" id="menuToggle" aria-label="Toggle Navigation">
                            <i class="fas fa-bars"></i>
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
                                                <span class="mega-menu-desc">Daftar profil anggota dewan, fraksi, komisi, dan daerah pemilihan</span>
                                            </span>
                                        </a>
                                        <a href="{{ route('tentang.alat-kelengkapan') }}" class="mega-menu-item {{ request()->routeIs('tentang.alat-kelengkapan') ? 'active' : '' }}">
                                            <span class="mega-menu-icon"><i class="fas fa-sitemap" aria-hidden="true"></i></span>
                                            <span>
                                                <span class="mega-menu-title">Alat Kelengkapan (AKD)</span>
                                                <span class="mega-menu-desc">Susunan fraksi, Komisi I–V, dan badan-badan pendukung dewan</span>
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
                                                <span class="mega-menu-desc">Pemantauan Raperda, Prolegda, dan masukan masyarakat (Simasleg)</span>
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
                                                <span class="mega-menu-desc">Rapat dengar pendapat, pengawasan Perda, dan tindak lanjut aspirasi</span>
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
                                <a href="{{ route('anggota.index') }}" class="nav-link {{ request()->routeIs('anggota.*') ? 'active' : '' }}">Anggota Dewan</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('berita.index') }}" class="nav-link {{ request()->routeIs('berita.*') ? 'active' : '' }}">Berita</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('dokumen.index') }}" class="nav-link {{ request()->routeIs('dokumen.*') ? 'active' : '' }}">Dokumen & JDIH</a>
                            </li>
                        </ul>
                        
                        <!-- Search Box -->
                        <form action="{{ route('search') }}" method="GET" class="search-box">
                            <input type="text" name="q" class="search-input" placeholder="Cari informasi..." value="{{ request('q') }}">
                            <button type="submit" class="search-btn" aria-label="Cari">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </nav>
                </div>
            </div>
        </div>
    </header>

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
                    <h3>Dewan Perwakilan Rakyat Daerah Tangerang Selatan</h3>
                    <p>Lembaga negara yang memegang kekuasaan membentuk undang-undang, fungsi anggaran, dan fungsi pengawasan.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/share/1J4U6PB2gA/" class="social-link" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://x.com/dprdtangselkota" class="social-link" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://instagram.com/dprdtangselkota" class="social-link" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://youtube.com/@dprdtangerangselatan" class="social-link" aria-label="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Contact Section -->
                <div class="footer-section">
                    <h3>Kontak</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> Jl. Raya Serpong No.1, Setu, Kec. Setu, Kota Tangerang Selatan, Banten 15314</li>
                        <li><i class="fas fa-phone"></i> (021) 7562233</li>
                        <li><i class="fas fa-fax"></i> (021) 5715.245</li>
                        <li><i class="fas fa-envelope"></i> humas@dpr.go.id</li>
                    </ul>
                </div>
                
                <!-- Quick Links -->
                <div class="footer-section">
                    <h3>Tautan Cepat</h3>
                    <ul>
                        <li><a href="{{ route('tentang.profil') }}">Profil DPRD</a></li>
                        <li><a href="{{ route('tentang.alat-kelengkapan') }}">Alat Kelengkapan Dewan</a></li>
                        <li><a href="{{ route('tentang.sejarah') }}">Sejarah DPRD</a></li>
                        <li><a href="{{ route('tentang.sekretariat') }}">Sekretariat Jenderal</a></li>
                        <li><a href="{{ route('berita.index') }}">Berita Terkini</a></li>
                        <li><a href="{{ route('anggota.index') }}">Anggota DPRD Tangerang Selatan</a></li>
                        <li><a href="{{ route('dokumen.jdih') }}">JDIH</a></li>
                    </ul>
                </div>
                
                <!-- Apps Section -->
                <div class="footer-section">
                    <h3>Aplikasi Mobile</h3>
                    <p>Unduh aplikasi DPRD Tangerang Selatan untuk akses lebih mudah</p>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-top: 1rem;">
                        <a href="#" style="display: inline-block;">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Get it on Google Play" style="height: 40px;">
                        </a>
                        <a href="#" style="display: inline-block;">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="Download on the App Store" style="height: 40px;">
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <p>&copy; 2026 Dewan Perwakilan Rakyat Daerah Kota Tangerang Selatan. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Mobile Menu & Mega-Menu Dropdown Toggles
        const menuToggle = document.getElementById('menuToggle');
        const navMenu = document.getElementById('navMenu');
        const dropdownItems = document.querySelectorAll('.nav-item.has-dropdown');

        function setMobileMenuState(open) {
            if (!navMenu || !menuToggle) return;
            navMenu.classList.toggle('is-open', open);
            menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        function setDropdownState(item, open) {
            if (!item) return;
            const toggle = item.querySelector('.nav-link-dropdown');
            item.classList.toggle('is-open', open);
            if (toggle) {
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
        }

        function closeAllDropdowns(exceptItem = null) {
            dropdownItems.forEach(function(item) {
                if (item !== exceptItem) {
                    setDropdownState(item, false);
                }
            });
        }

        if (menuToggle && navMenu) {
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.addEventListener('click', function(event) {
                event.stopPropagation();
                setMobileMenuState(!navMenu.classList.contains('is-open'));
            });
        }

        dropdownItems.forEach(function(item) {
            const toggle = item.querySelector('.nav-link-dropdown');
            if (!toggle) return;
            toggle.addEventListener('click', function(event) {
                if (window.innerWidth < 1024) {
                    event.preventDefault();
                    const willOpen = !item.classList.contains('is-open');
                    closeAllDropdowns(item);
                    setDropdownState(item, willOpen);
                }
            });
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeAllDropdowns();
                if (window.innerWidth < 1024) {
                    setMobileMenuState(false);
                }
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.nav-main')) {
                closeAllDropdowns();
                if (window.innerWidth < 1024) {
                    setMobileMenuState(false);
                }
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                setMobileMenuState(false);
                closeAllDropdowns();
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>