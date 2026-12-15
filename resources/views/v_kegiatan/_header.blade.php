{{-- Page Banner --}}
<section class="page-banner">
    <div class="container">
        <nav aria-label="Breadcrumb" class="page-breadcrumb">
            <a href="{{ route('beranda') }}">Beranda</a>
            <span aria-hidden="true" style="margin: 0 0.4rem;">/</span>
            <a href="{{ route('kegiatan.agenda') }}">Kegiatan</a>
            <span aria-hidden="true" style="margin: 0 0.4rem;">/</span>
            <span aria-current="page">{{ $crumb }}</span>
        </nav>
        <h1>{{ $heading }}</h1>
        <p class="page-banner-desc">{{ $subtitle }}</p>
    </div>
</section>

{{-- Sub-nav Kegiatan (sesuai Sitemap PRD: Agenda, Legislasi, Anggaran, Pengawasan, Diplomasi, Berita) --}}
<section class="page-subnav" aria-label="Navigasi bagian Kegiatan">
    <div class="container">
        <nav class="page-subnav-list" aria-label="Submenu Kegiatan DPRD">
            @foreach([
                ['kegiatan.agenda',     'Agenda Kegiatan',    request()->routeIs('kegiatan.agenda')],
                ['kegiatan.legislasi',  'Fungsi Legislasi',   request()->routeIs('kegiatan.legislasi')],
                ['kegiatan.anggaran',   'Fungsi Anggaran',    request()->routeIs('kegiatan.anggaran')],
                ['kegiatan.pengawasan', 'Fungsi Pengawasan',  request()->routeIs('kegiatan.pengawasan')],
                ['kegiatan.diplomasi',  'Diplomasi Parlemen', request()->routeIs('kegiatan.diplomasi')],
                ['berita.index',        'Berita Terkini',     request()->routeIs('berita.*')],
            ] as [$routeName, $label, $isActive])
            <a href="{{ route($routeName) }}"
               class="page-subnav-link {{ $isActive ? 'active' : '' }}"
               @if($isActive) aria-current="page" @endif>
                {{ $label }}
            </a>
            @endforeach
        </nav>
    </div>
</section>
