@extends('v_layouts.app')

@section('title', 'TV Parlemen')
@section('meta_description', 'Kanal resmi TV Parlemen DPRD Kota Tangerang Selatan — tayangan PROFIL DPRD 2024, siaran rapat paripurna, dan liputan kegiatan dewan.')

@section('content')

<section class="page-banner">
    <div class="container">
        <nav aria-label="Breadcrumb" class="page-breadcrumb">
            <a href="{{ route('beranda') }}">Beranda</a>
            <span aria-hidden="true" style="margin: 0 0.4rem;">/</span>
            <span>Media</span>
            <span aria-hidden="true" style="margin: 0 0.4rem;">/</span>
            <span aria-current="page">TV Parlemen</span>
        </nav>
        <h1>TV Parlemen DPRD Kota Tangerang Selatan</h1>
        <p class="page-banner-desc">Siaran langsung sidang paripurna, dokumentasi kegiatan, dan profil kelembagaan DPRD</p>
    </div>
</section>

<section class="py-8 bg-soft">
    <div class="container">
        <div style="max-width: 920px; margin: 0 auto;">
            <div style="position: relative; padding-bottom: 56.25%; background: linear-gradient(135deg, #082a4f 0%, #0b3c6f 60%, #1e6bb8 100%); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-lg);">
                <span class="badge badge-live" style="position: absolute; top: 1rem; left: 1rem; z-index: 2;">● LIVE</span>
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: white; width: 90%; max-width: 580px; padding: 1.5rem;">
                    <i class="fab fa-youtube" style="font-size: 4.5rem; margin-bottom: 1rem; color: #ff4d4d;" aria-hidden="true"></i>
                    <h2 style="color: white; margin-bottom: 0.5rem;">PROFIL DPRD 2024</h2>
                    <p style="color: rgba(255, 255, 255, 0.92); margin-bottom: 1.5rem;">
                        Tonton tayangan resmi <strong>PROFIL DPRD 2024</strong> serta siaran kegiatan DPRD Kota Tangerang Selatan melalui kanal YouTube resmi kami.
                    </p>
                    <div style="display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap;">
                        <a href="https://www.youtube.com/@dprdtangerangselatan/featured"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-white">
                            <i class="fab fa-youtube" style="margin-right: 0.4rem;" aria-hidden="true"></i> Buka YouTube PROFIL DPRD 2024
                        </a>
                        <a href="{{ route('kegiatan.agenda') }}" class="btn btn-outline-white">
                            <i class="fas fa-calendar-alt" style="margin-right: 0.4rem;" aria-hidden="true"></i> Lihat Jadwal Sidang
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-3 mt-6">
                <div class="card">
                    <div class="card-body">
                        <h3 style="font-size: 1.05rem; color: var(--primary); margin-bottom: 0.4rem;">
                            <i class="fas fa-film" style="margin-right: 0.4rem;" aria-hidden="true"></i>PROFIL DPRD 2024
                        </h3>
                        <p class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.75rem;">
                            Tayangan pengenalan lembaga, pimpinan, komisi, dan tugas fungsi DPRD Kota Tangerang Selatan.
                        </p>
                        <a href="https://www.youtube.com/@dprdtangerangselatan/featured" target="_blank" rel="noopener noreferrer" style="font-size: 0.875rem; font-weight: 600;">
                            Tonton di YouTube <i class="fas fa-external-link-alt" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <h3 style="font-size: 1.05rem; color: var(--primary); margin-bottom: 0.4rem;">
                            <i class="fas fa-calendar-check" style="margin-right: 0.4rem;" aria-hidden="true"></i>Agenda Persidangan
                        </h3>
                        <p class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.75rem;">
                            Pantau jadwal rapat paripurna, rapat komisi, dan rapat dengar pendapat terbaru.
                        </p>
                        <a href="{{ route('kegiatan.agenda') }}" style="font-size: 0.875rem; font-weight: 600;">
                            Buka Agenda Kegiatan <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <h3 style="font-size: 1.05rem; color: var(--primary); margin-bottom: 0.4rem;">
                            <i class="fas fa-newspaper" style="margin-right: 0.4rem;" aria-hidden="true"></i>Liputan Berita
                        </h3>
                        <p class="text-muted" style="font-size: 0.875rem; margin-bottom: 0.75rem;">
                            Baca rangkuman berita resmi seputar kegiatan dan produk hukum DPRD Kota Tangerang Selatan.
                        </p>
                        <a href="{{ route('berita.index') }}" style="font-size: 0.875rem; font-weight: 600;">
                            Lihat Berita Terkini <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
