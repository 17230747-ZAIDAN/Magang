@extends('v_layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Portal resmi DPRD Kota Tangerang Selatan - Informasi berita, agenda, anggota dewan, dan dokumen legislasi')

@section('content')

<!-- Hero Section -->
<section class="hero-home">
    <div class="container">
        <div class="hero-home-inner">
            <span class="hero-kicker">
                <i class="fas fa-landmark" aria-hidden="true"></i>
                Portal Resmi DPRD Kota Tangerang Selatan
            </span>
            <h1>Transparansi &amp; Informasi Parlemen untuk Masyarakat</h1>
            <p>
                Akses informasi terbaru seputar kegiatan dewan, profil anggota DPRD berdasarkan dapil dan komisi, jadwal sidang, serta produk hukum daerah Kota Tangerang Selatan.
            </p>
            <div class="hero-actions">
                <a href="{{ route('anggota.index') }}" class="btn btn-accent">
                    <i class="fas fa-users" style="margin-right: 0.45rem;" aria-hidden="true"></i> Lihat Anggota Dewan
                </a>
                <a href="{{ route('kegiatan.agenda') }}" class="btn btn-outline-white">
                    <i class="fas fa-calendar-alt" style="margin-right: 0.45rem;" aria-hidden="true"></i> Agenda Sidang
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Layanan Utama Section (4 Kolom) -->
<section class="quick-services-section">
    <div class="container">
        <div class="grid grid-cols-4">
            <a href="{{ route('berita.index') }}" class="quick-service-card">
                <div class="quick-service-icon">
                    <i class="fas fa-newspaper" aria-hidden="true"></i>
                </div>
                <h3>Berita Terkini</h3>
                <p>Informasi dan liputan terbaru seputar kegiatan DPRD Kota Tangerang Selatan</p>
            </a>

            <a href="{{ route('anggota.index') }}" class="quick-service-card">
                <div class="quick-service-icon">
                    <i class="fas fa-users" aria-hidden="true"></i>
                </div>
                <h3>Anggota Dewan</h3>
                <p>Cari profil wakil rakyat berdasarkan partai, dapil, dan Komisi I–IV</p>
            </a>

            <a href="{{ route('dokumen.index') }}" class="quick-service-card">
                <div class="quick-service-icon">
                    <i class="fas fa-file-alt" aria-hidden="true"></i>
                </div>
                <h3>Dokumen &amp; Risalah</h3>
                <p>Akses dokumen rapat, risalah sidang, dan laporan kinerja dewan</p>
            </a>

            <a href="{{ route('dokumen.jdih') }}" class="quick-service-card">
                <div class="quick-service-icon">
                    <i class="fas fa-gavel" aria-hidden="true"></i>
                </div>
                <h3>JDIH</h3>
                <p>Database produk hukum daerah: Perda, keputusan, dan regulasi terkait</p>
            </a>
        </div>
    </div>
</section>

<!-- Berita Terkini Section -->
<section class="pt-8 pb-8">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-heading-bar" aria-hidden="true"></span>
                <h2>Berita Terkini</h2>
                <p class="text-muted">Informasi terbaru seputar kegiatan dan kebijakan DPRD Tangerang Selatan</p>
            </div>
            <a href="{{ route('berita.index') }}" class="btn btn-primary btn-sm">
                Lihat Semua Berita <i class="fas fa-arrow-right" style="margin-left: 0.35rem;" aria-hidden="true"></i>
            </a>
        </div>

        @if($latestNews->count() > 0)
        <div class="grid grid-cols-3">
            @foreach($latestNews as $news)
            <a href="{{ route('berita.show', $news->slug) }}" class="card news-card">
                @if($news->image)
                <img src="{{ asset($news->image) }}" alt="{{ $news->title }}" class="card-img">
                @else
                <div class="card-img news-card-placeholder">
                    <i class="fas fa-image" style="font-size: 2.75rem; color: rgba(255,255,255,0.45);" aria-hidden="true"></i>
                </div>
                @endif
                <div class="card-body">
                    <div class="card-meta">
                        <span><i class="far fa-calendar" aria-hidden="true"></i> {{ $news->formatted_date }}</span>
                        <span class="badge badge-primary">{{ $news->category }}</span>
                    </div>
                    <h3 class="card-title">{{ $news->title }}</h3>
                    <p class="card-text" style="margin-bottom: 0;">{{ $news->excerpt }}</p>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div class="empty-state-box">
            <i class="fas fa-newspaper" aria-hidden="true"></i>
            <p>Belum ada berita tersedia saat ini.</p>
        </div>
        @endif
    </div>
</section>

<!-- TV Parlemen Section -->
<section class="bg-soft pt-8 pb-8">
    <div class="container">
        <div class="tv-panel">
            <a href="https://www.youtube.com/@dprdtangerangselatan/featured"
               target="_blank"
               rel="noopener noreferrer"
               class="tv-panel-media"
               style="text-decoration: none;"
               aria-label="Tonton TV Parlemen di YouTube">
                <span class="badge badge-live" style="position: absolute; top: 1rem; left: 1rem;">● LIVE</span>
                <div class="tv-play-ring">
                    <i class="fas fa-play" style="margin-left: 4px;" aria-hidden="true"></i>
                </div>
                <strong style="font-size: 1.15rem; letter-spacing: 0.02em;">PROFIL DPRD 2024</strong>
                <span style="font-size: 0.85rem; color: rgba(255,255,255,0.8); margin-top: 0.25rem;">
                    Kanal YouTube Resmi TV Parlemen
                </span>
            </a>

            <div class="tv-panel-body">
                <span class="section-heading-bar" aria-hidden="true"></span>
                <h2>TV Parlemen</h2>
                <p class="text-muted" style="margin-bottom: 1.5rem;">
                    Saksikan tayangan profil kelembagaan, rapat paripurna, dan dokumentasi kegiatan DPRD Kota Tangerang Selatan secara langsung melalui kanal YouTube resmi.
                </p>
                <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                    <a href="https://www.youtube.com/@dprdtangerangselatan/featured"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-primary btn-sm">
                        <i class="fab fa-youtube" style="margin-right: 0.4rem;" aria-hidden="true"></i> Tonton di YouTube
                    </a>
                    <a href="{{ route('media.tv') }}" class="btn btn-secondary btn-sm">
                        Halaman TV Parlemen
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dokumen Terbaru Section -->
<section class="pt-8 pb-8">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-heading-bar" aria-hidden="true"></span>
                <h2>Dokumen Terbaru</h2>
                <p class="text-muted">Dokumen publik, produk hukum, dan risalah rapat terkini</p>
            </div>
            <a href="{{ route('dokumen.index') }}" class="btn btn-primary btn-sm">
                Lihat Semua Dokumen <i class="fas fa-arrow-right" style="margin-left: 0.35rem;" aria-hidden="true"></i>
            </a>
        </div>

        @if($latestDocuments->count() > 0)
        <div class="doc-list">
            @foreach($latestDocuments as $document)
            <div class="doc-row">
                <div class="doc-row-main">
                    <div class="doc-icon-box" aria-hidden="true">
                        <i class="fas fa-file-pdf"></i>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div style="display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap; margin-bottom: 0.4rem;">
                            <span class="badge badge-accent">{{ $document->type }}</span>
                            @if($document->year)
                            <span class="text-muted" style="font-size: 0.825rem; font-weight: 500;">Tahun {{ $document->year }}</span>
                            @endif
                        </div>
                        <h3 style="font-size: 1.05rem; margin-bottom: 0.3rem;">
                            <a href="{{ route('dokumen.show', $document->slug) }}" style="color: var(--text); text-decoration: none;">
                                {{ $document->title }}
                            </a>
                        </h3>
                        @if($document->number)
                        <p class="text-muted" style="font-size: 0.85rem; margin-bottom: 0.4rem;">{{ $document->full_number }}</p>
                        @endif
                        <div style="display: flex; gap: 1.25rem; flex-wrap: wrap; font-size: 0.8rem; color: var(--text-light);">
                            <span><i class="far fa-calendar" aria-hidden="true"></i> {{ $document->formatted_document_date }}</span>
                            @if($document->file_size)
                            <span><i class="fas fa-file" aria-hidden="true"></i> {{ $document->formatted_file_size }}</span>
                            @endif
                            <span><i class="fas fa-download" aria-hidden="true"></i> {{ $document->downloads }}x diunduh</span>
                        </div>
                    </div>
                </div>
                <div class="doc-row-actions">
                    <a href="{{ route('dokumen.show', $document->slug) }}" class="btn btn-sm btn-secondary">Detail</a>
                    @if($document->download_url)
                    <a href="{{ route('dokumen.download', $document->slug) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-download" aria-hidden="true"></i> Unduh
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state-box">
            <i class="fas fa-file-alt" aria-hidden="true"></i>
            <p>Belum ada dokumen tersedia saat ini.</p>
        </div>
        @endif
    </div>
</section>

<!-- Agenda Hari Ini Section -->
<section class="bg-soft pt-8 pb-8">
    <div class="container">
        <div class="text-center mb-6">
            <span class="section-heading-bar" aria-hidden="true"></span>
            <h2 style="color: var(--primary); margin-bottom: 0.25rem;">Agenda Hari Ini</h2>
            <p class="text-muted" style="margin: 0;">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
        </div>

        @if($todayAgendas->count() > 0)
        <div class="agenda-list">
            @foreach($todayAgendas as $agenda)
            <div class="agenda-card">
                <div class="agenda-time-box">
                    <div class="time">{{ $agenda->start_time->format('H:i') }}</div>
                    <div class="zone">WIB</div>
                </div>
                <div style="flex: 1; min-width: 0;">
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.5rem;">
                        <span class="badge badge-{{ $agenda->status_color }}">{{ $agenda->status_label }}</span>
                        @if($agenda->commission)
                        <span class="badge badge-accent">{{ $agenda->commission }}</span>
                        @endif
                    </div>
                    <h3 style="font-size: 1.075rem; margin-bottom: 0.35rem;">{{ $agenda->title }}</h3>
                    @if($agenda->description)
                    <p class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.5rem;">{{ Str::limit($agenda->description, 150) }}</p>
                    @endif
                    @if($agenda->location)
                    <p style="font-size: 0.825rem; color: var(--text-muted); margin: 0;">
                        <i class="fas fa-map-marker-alt" style="color: var(--accent); margin-right: 0.3rem;" aria-hidden="true"></i>{{ $agenda->location }}
                    </p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state-box" style="max-width: 720px; margin: 0 auto;">
            <i class="fas fa-calendar-day" aria-hidden="true"></i>
            <p>Tidak ada agenda sidang terjadwal hari ini.</p>
        </div>
        @endif

        <div class="text-center mt-6">
            <a href="{{ route('kegiatan.agenda') }}" class="btn btn-secondary btn-sm">
                Lihat Semua Agenda <i class="fas fa-arrow-right" style="margin-left: 0.35rem;" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>

@endsection
