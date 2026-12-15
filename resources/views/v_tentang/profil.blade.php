@extends('v_layouts.app')

@section('title', 'Profil DPRD Kota Tangerang Selatan')
@section('meta_description', 'Profil dan informasi resmi Dewan Perwakilan Rakyat Daerah Kota Tangerang Selatan — tugas, fungsi, visi, misi, dan struktur kelembagaan.')

@section('content')

@include('v_tentang._header', [
    'crumb'    => 'Profil',
    'heading'  => 'Profil DPRD Kota Tangerang Selatan',
    'subtitle' => 'Lembaga perwakilan rakyat daerah yang menjalankan fungsi legislasi, anggaran, dan pengawasan',
])

{{-- Visi & Misi --}}
<section class="pt-8 pb-6 bg-soft">
    <div class="container">
        <div class="grid grid-cols-2" style="gap: 2rem;">
            <div class="card" style="border-top: 4px solid var(--primary);">
                <div class="card-body">
                    <div style="font-size: 2.25rem; color: var(--primary); margin-bottom: 1rem;" aria-hidden="true">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h2 style="font-size: 1.35rem; color: var(--primary); margin-bottom: 0.75rem;">Visi</h2>
                    <p style="font-style: italic; font-size: 1.05rem; line-height: 1.7; color: var(--text); margin-bottom: 0;">
                        "Terwujudnya DPRD Kota Tangerang Selatan yang aspiratif, akomodatif, representatif, dan berwibawa dalam menjalankan fungsi legislasi, anggaran, dan pengawasan demi mewujudkan Tangerang Selatan yang maju, mandiri, dan sejahtera."
                    </p>
                </div>
            </div>
            <div class="card" style="border-top: 4px solid var(--accent);">
                <div class="card-body">
                    <div style="font-size: 2.25rem; color: #8A6D0B; margin-bottom: 1rem;" aria-hidden="true">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h2 style="font-size: 1.35rem; color: var(--primary); margin-bottom: 0.75rem;">Misi</h2>
                    <ul style="padding-left: 1.25rem; line-height: 1.9; color: var(--text); margin-bottom: 0;">
                        <li>Meningkatkan kualitas produk legislasi daerah yang berpihak kepada rakyat</li>
                        <li>Memperkuat fungsi pengawasan pelaksanaan peraturan daerah dan kebijakan pemerintah daerah</li>
                        <li>Mendorong kebijakan anggaran yang transparan, akuntabel, dan berkeadilan</li>
                        <li>Memperluas partisipasi masyarakat dalam proses pembentukan kebijakan</li>
                        <li>Meningkatkan kapasitas dan profesionalisme kelembagaan DPRD</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Fungsi & Wewenang --}}
<section class="py-8">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Fungsi dan Wewenang</h2>
            <p class="text-muted">DPRD memiliki tiga fungsi utama yang diatur dalam undang-undang</p>
        </div>
        <div class="grid grid-cols-3">
            <div class="card text-center">
                <div class="card-body">
                    <div style="width: 72px; height: 72px; border-radius: 50%; background: var(--primary); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.25rem;" aria-hidden="true">
                        <i class="fas fa-gavel"></i>
                    </div>
                    <h3 class="card-title">Fungsi Legislasi</h3>
                    <p style="color: var(--text-muted); font-size: 0.925rem;">Membentuk Peraturan Daerah (Perda) bersama kepala daerah. Setiap produk legislasi merupakan cerminan kebutuhan dan aspirasi masyarakat Tangerang Selatan.</p>
                    <a href="{{ route('dokumen.jdih') }}" class="btn btn-sm btn-secondary">Lihat Produk Hukum</a>
                </div>
            </div>
            <div class="card text-center">
                <div class="card-body">
                    <div style="width: 72px; height: 72px; border-radius: 50%; background: #8A6D0B; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.25rem;" aria-hidden="true">
                        <i class="fas fa-coins"></i>
                    </div>
                    <h3 class="card-title">Fungsi Anggaran</h3>
                    <p style="color: var(--text-muted); font-size: 0.925rem;">Membahas dan menyetujui Rancangan APBD bersama kepala daerah. Memastikan alokasi anggaran sesuai prioritas pembangunan dan kepentingan rakyat.</p>
                    <a href="{{ route('dokumen.index') }}" class="btn btn-sm btn-secondary">Lihat Dokumen Kinerja</a>
                </div>
            </div>
            <div class="card text-center">
                <div class="card-body">
                    <div style="width: 72px; height: 72px; border-radius: 50%; background: #1E6B43; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.25rem;" aria-hidden="true">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="card-title">Fungsi Pengawasan</h3>
                    <p style="color: var(--text-muted); font-size: 0.925rem;">Mengawasi pelaksanaan Perda dan peraturan perundang-undangan lainnya, serta pelaksanaan kebijakan pemerintah daerah Kota Tangerang Selatan.</p>
                    <a href="{{ route('aspirasi.create') }}" class="btn btn-sm btn-secondary">Sampaikan Aspirasi</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Hak & Kewajiban --}}
<section class="py-8 bg-soft">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Hak dan Kewajiban DPRD</h2>
        </div>
        <div class="grid grid-cols-2" style="gap: 2rem;">
            <div class="card">
                <div class="card-body">
                    <h3 style="color: var(--primary); border-bottom: 2px solid var(--primary); padding-bottom: .5rem; margin-bottom: 1rem;">
                        <i class="fas fa-check-circle" style="margin-right: .5rem;" aria-hidden="true"></i>Hak DPRD
                    </h3>
                    <ul style="list-style: none; padding: 0; line-height: 2.1; margin-bottom: 0;">
                        @foreach($rights as $item)
                        <li style="display: flex; align-items: flex-start; gap: .5rem;">
                            <i class="fas fa-check" style="color: var(--primary); margin-top: .35rem; flex-shrink: 0;" aria-hidden="true"></i>
                            <span>{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h3 style="color: #8A6D0B; border-bottom: 2px solid var(--accent); padding-bottom: .5rem; margin-bottom: 1rem;">
                        <i class="fas fa-tasks" style="margin-right: .5rem;" aria-hidden="true"></i>Kewajiban DPRD
                    </h3>
                    <ul style="list-style: none; padding: 0; line-height: 2.1; margin-bottom: 0;">
                        @foreach($obligations as $item)
                        <li style="display: flex; align-items: flex-start; gap: .5rem;">
                            <i class="fas fa-check" style="color: #8A6D0B; margin-top: .35rem; flex-shrink: 0;" aria-hidden="true"></i>
                            <span>{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Statistik Kelembagaan --}}
<section class="py-8">
    <div class="container">
        <div class="text-center mb-6">
            <h2>DPRD Kota Tangerang Selatan dalam Angka</h2>
            <p class="text-muted">Komposisi kelembagaan Periode 2024–2029</p>
        </div>
        <div class="grid grid-cols-4">
            @foreach($institutionalStats as $stat)
            <div class="card text-center">
                <div class="card-body">
                    <i class="{{ $stat['icon'] }}" style="font-size: 2.25rem; color: {{ $stat['color'] === 'var(--accent)' ? '#8A6D0B' : $stat['color'] }};" aria-hidden="true"></i>
                    <div style="font-size: 2.5rem; font-weight: 700; color: {{ $stat['color'] === 'var(--accent)' ? '#8A6D0B' : $stat['color'] }}; margin: .5rem 0;">{{ $stat['value'] }}</div>
                    <p class="text-muted" style="margin: 0; font-size: .9rem;">{{ $stat['label'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @if($portalCounts['members'] > 0 || $portalCounts['documents'] > 0)
        <div class="text-center mt-4">
            <p class="text-muted" style="font-size: 0.9rem; margin-bottom: 0;">
                Tersedia di Portal:
                <a href="{{ route('anggota.index') }}"><strong>{{ $portalCounts['members'] }} Profil Anggota Dewan</strong></a>
                &middot;
                <a href="{{ route('dokumen.index') }}"><strong>{{ $portalCounts['documents'] }} Dokumen Publik &amp; Peraturan</strong></a>
            </p>
        </div>
        @endif
    </div>
</section>

{{-- Pimpinan DPRD --}}
<section class="py-8 bg-soft">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Pimpinan DPRD Kota Tangerang Selatan</h2>
            <p class="text-muted">Periode 2024–2029</p>
        </div>
        <div class="grid grid-cols-4">
            @foreach($leaders as $leader)
            <div class="card text-center">
                <div class="card-body">
                    <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--primary); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1rem;" aria-hidden="true">
                        <i class="{{ $leader['icon'] }}"></i>
                    </div>
                    <span class="badge badge-primary" style="margin-bottom: .5rem; border-radius: 20px;">{{ $leader['jabatan'] }}</span>
                    <h3 style="font-size: 1rem; font-weight: 600; margin: .25rem 0 .15rem;">{{ $leader['nama'] }}</h3>
                    <p class="text-muted" style="font-size: .85rem; margin: 0;">Fraksi {{ $leader['fraksi'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('tentang.alat-kelengkapan') }}" class="btn btn-secondary">
                <i class="fas fa-sitemap" style="margin-right: .4rem;" aria-hidden="true"></i> Lihat Alat Kelengkapan Dewan
            </a>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="tentang-cta">
    <div class="container">
        <h2>Ingin Tahu Lebih Lanjut?</h2>
        <p>Temukan informasi anggota dewan, telusuri dokumen legislasi, dan sampaikan aspirasi Anda secara langsung.</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('anggota.index') }}" class="btn btn-outline-white">
                <i class="fas fa-users" style="margin-right: .4rem;" aria-hidden="true"></i> Lihat Anggota Dewan
            </a>
            <a href="{{ route('aspirasi.create') }}" class="btn btn-white">
                <i class="fas fa-comment-dots" style="margin-right: .4rem;" aria-hidden="true"></i> Sampaikan Aspirasi
            </a>
        </div>
    </div>
</section>

@endsection
