{{-- Page Banner --}}
<section class="tentang-banner">
    <div class="container">
        <nav aria-label="Breadcrumb" class="tentang-breadcrumb">
            <a href="{{ route('beranda') }}">Beranda</a>
            <span aria-hidden="true" style="margin: 0 0.4rem;">/</span>
            <a href="{{ route('tentang.profil') }}">Tentang</a>
            <span aria-hidden="true" style="margin: 0 0.4rem;">/</span>
            <span aria-current="page">{{ $crumb }}</span>
        </nav>
        <h1>{{ $heading }}</h1>
        <p class="tentang-banner-desc">{{ $subtitle }}</p>
    </div>
</section>

{{-- Sub-nav Tentang (sesuai Sitemap PRD: Profil, Informasi Anggota, AKD, Sejarah, Sekretariat) --}}
<section class="tentang-subnav" aria-label="Navigasi bagian Tentang">
    <div class="container">
        <nav class="tentang-subnav-list" aria-label="Submenu Tentang DPRD">
            @foreach([
                ['tentang.profil',           'Profil Lembaga',      request()->routeIs('tentang.profil')],
                ['anggota.index',            'Informasi Anggota',   request()->routeIs('anggota.*')],
                ['tentang.alat-kelengkapan', 'Alat Kelengkapan',    request()->routeIs('tentang.alat-kelengkapan')],
                ['tentang.sejarah',          'Sejarah',             request()->routeIs('tentang.sejarah')],
                ['tentang.sekretariat',      'Sekretariat Jenderal',request()->routeIs('tentang.sekretariat')],
            ] as [$routeName, $label, $isActive])
            <a href="{{ route($routeName) }}"
               class="tentang-subnav-link {{ $isActive ? 'active' : '' }}"
               @if($isActive) aria-current="page" @endif>
                {{ $label }}
            </a>
            @endforeach
        </nav>
    </div>
</section>
