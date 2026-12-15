@extends('v_layouts.app')

@section('title', 'Diplomasi Parlemen DPRD')
@section('meta_description', 'Kegiatan diplomasi parlemen, kemitraan antardaerah, kunjungan kerja, dan forum kolaborasi DPRD Kota Tangerang Selatan.')

@section('content')

@include('v_kegiatan._header', [
    'crumb'    => 'Diplomasi Parlemen',
    'heading'  => 'Diplomasi & Kemitraan Parlemen',
    'subtitle' => 'Membangun jejaring kerja sama antardaerah, pertukaran inovasi tata kelola, dan forum kemitraan strategis',
])

{{-- Statistik Diplomasi --}}
<section class="pt-8 pb-6 bg-soft">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Aktivitas Kemitraan &amp; Diplomasi</h2>
            <p class="text-muted">Ringkasan kunjungan kerja, penerimaan delegasi, dan forum kolaborasi antarlembaga</p>
        </div>
        <div class="grid grid-cols-4">
            @foreach($stats as $stat)
            <div class="card text-center">
                <div class="card-body">
                    <i class="{{ $stat['icon'] }}" style="font-size: 2.25rem; color: {{ $stat['color'] }};" aria-hidden="true"></i>
                    <div style="font-size: 2.25rem; font-weight: 700; color: {{ $stat['color'] }}; margin: 0.4rem 0;">{{ $stat['value'] }}</div>
                    <p class="text-muted" style="margin: 0; font-size: 0.875rem;">{{ $stat['label'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Program Diplomasi Parlemen --}}
<section class="py-8">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Fokus Kerja Sama &amp; Kemitraan</h2>
            <p class="text-muted">Pilar kolaborasi DPRD Kota Tangerang Selatan dengan mitra strategis</p>
        </div>
        <div class="grid grid-cols-2" style="gap: 1.5rem;">
            @foreach($programs as $program)
            <div class="card" style="border-top: 4px solid {{ $program['warna'] }};">
                <div class="card-body" style="display: flex; gap: 1rem; align-items: flex-start;">
                    <div style="width: 52px; height: 52px; border-radius: 12px; background: {{ $program['warna'] }}; color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.35rem;" aria-hidden="true">
                        <i class="{{ $program['icon'] }}"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1.05rem; margin-bottom: 0.4rem;">{{ $program['judul'] }}</h3>
                        <p class="text-muted" style="font-size: 0.875rem; margin: 0;">{{ $program['deskripsi'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@include('v_kegiatan._related', [
    'topic'        => 'Diplomasi Parlemen',
    'newsCategory' => 'Diplomasi Parlemen',
])

{{-- CTA Kunjungan & Kontak --}}
<section class="page-cta">
    <div class="container">
        <h2>Ajukan Kunjungan Kerja atau Forum Kemitraan</h2>
        <p>Instansi pemerintah, delegasi parlemen daerah, dan institusi pendidikan dapat berkoordinasi melalui Sekretariat DPRD.</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('tentang.sekretariat') }}" class="btn btn-white">
                <i class="fas fa-building" style="margin-right: 0.4rem;" aria-hidden="true"></i> Sekretariat DPRD
            </a>
            <a href="{{ route('kontak') }}" class="btn btn-outline-white">
                <i class="fas fa-envelope" style="margin-right: 0.4rem;" aria-hidden="true"></i> Hubungi Humas &amp; Protokol
            </a>
        </div>
    </div>
</section>

@endsection
