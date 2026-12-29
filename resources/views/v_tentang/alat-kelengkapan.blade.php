@extends('v_layouts.app')

@section('title', 'Alat Kelengkapan DPRD Kota Tangerang Selatan')
@section('meta_description', 'Alat Kelengkapan Dewan (AKD) DPRD Kota Tangerang Selatan: Pimpinan, Fraksi, Komisi I–IV, Bapemperda, Badan Anggaran, Badan Musyawarah, dan Badan Kehormatan.')

@section('content')

@include('v_tentang._header', [
    'crumb'    => 'Alat Kelengkapan',
    'heading'  => 'Alat Kelengkapan Dewan (AKD)',
    'subtitle' => 'Organ-organ dewan yang menjalankan fungsi legislasi, anggaran, dan pengawasan secara spesifik',
])

{{-- Intro --}}
<section class="pt-8 pb-4">
    <div class="container">
        <div class="card" style="border-left: 5px solid var(--primary); max-width: 860px; margin: 0 auto;">
            <div class="card-body">
                <h2 style="font-size: 1.25rem; color: var(--primary); margin-bottom: 0.75rem;">Tentang Alat Kelengkapan Dewan</h2>
                <p style="line-height: 1.8; margin: 0; font-size: 1rem; color: var(--text-muted);">
                    Alat Kelengkapan Dewan (AKD) adalah organ-organ yang dibentuk DPRD untuk membantu pelaksanaan tugas dan fungsinya sesuai Tata Tertib DPRD. Setiap AKD memiliki tugas, wewenang, dan bidang mitra kerja yang berbeda sehingga seluruh aspek penyelenggaraan pemerintahan daerah dapat diawasi dan dilegislasi secara menyeluruh.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Fraksi --}}
<section class="py-8 bg-soft">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Fraksi DPRD</h2>
            <p class="text-muted">Periode 2024–2029 &middot; Total 50 kursi dari 10 partai politik tergabung dalam 8 fraksi</p>
        </div>
        <div class="grid grid-cols-4">
            @foreach($factions as $faction)
            <div class="card">
                <div class="card-body">
                    <div style="display: flex; align-items: center; gap: .75rem; margin-bottom: 1rem;">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: {{ $faction['bg'] }}; color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;" aria-hidden="true">
                            <i class="{{ $faction['icon'] }}"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 1rem; font-weight: 600; margin: 0;">{{ $faction['nama'] }}</h3>
                            <p class="text-muted" style="font-size: .8rem; margin: 0;">{{ $faction['partai'] }}</p>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: .5rem;">
                        <i class="fas fa-chair" style="color: {{ $faction['text'] }};" aria-hidden="true"></i>
                        <span style="font-weight: 600;">{{ $faction['kursi'] }} Kursi</span>
                    </div>
                    <div style="background: #e9ecef; border-radius: 4px; height: 6px; margin-top: .5rem;" role="progressbar" aria-valuenow="{{ round($faction['kursi']/50*100) }}" aria-valuemin="0" aria-valuemax="100" aria-label="Persentase kursi {{ $faction['nama'] }}">
                        <div style="background: {{ $faction['bg'] }}; width: {{ round($faction['kursi']/50*100) }}%; height: 100%; border-radius: 4px;"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: .5rem;">
                        <span class="text-muted" style="font-size: .78rem;">{{ round($faction['kursi']/50*100) }}% dari total kursi</span>
                        <a href="{{ route('anggota.index', ['faction' => $faction['factionKey']]) }}" style="font-size: .8rem; font-weight: 600;">
                            Lihat Anggota <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Komisi --}}
<section class="py-8">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Komisi-Komisi DPRD</h2>
            <p class="text-muted">Setiap komisi mengawasi mitra kerja perangkat daerah Kota Tangerang Selatan yang relevan</p>
        </div>

        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            @foreach($commissions as $komisi)
            <div class="card" style="border-left: 5px solid {{ $komisi['warna'] }};">
                <div class="card-body">
                    <div style="display: flex; align-items: flex-start; gap: 1.25rem; flex-wrap: wrap;">
                        <div style="flex-shrink: 0; width: 56px; height: 56px; border-radius: 12px; background: {{ $komisi['warna'] }}; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;" aria-hidden="true">
                            <i class="{{ $komisi['icon'] }}"></i>
                        </div>
                        <div style="flex: 1; min-width: 240px;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 0.5rem;">
                                <div>
                                    <h3 style="font-size: 1.15rem; margin: 0 0 .2rem; color: {{ $komisi['warna'] }};">{{ $komisi['nama'] }}</h3>
                                    <p style="font-size: 1rem; font-weight: 500; margin: 0; color: var(--text);">{{ $komisi['bidang'] }}</p>
                                </div>
                                <a href="{{ route('anggota.commission', $komisi['nama']) }}" class="btn btn-sm btn-secondary">
                                    Anggota {{ $komisi['nama'] }}
                                </a>
                            </div>
                            <p style="font-size: .875rem; color: var(--text-muted); margin-bottom: .75rem;"><strong>Mitra kerja:</strong> {{ $komisi['mitra'] }}</p>
                            <div style="display: flex; flex-wrap: wrap; gap: .5rem;">
                                @foreach($komisi['tugas'] as $t)
                                <span style="background: {{ $komisi['warna'] }}14; color: {{ $komisi['warna'] }}; font-size: .8rem; padding: .25rem .7rem; border-radius: 20px; font-weight: 600;">{{ $t }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Badan-badan --}}
<section class="py-8 bg-soft">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Badan-Badan Dewan</h2>
            <p class="text-muted">Badan pendukung yang menjalankan tugas strategis dan tata kelola internal DPRD</p>
        </div>
        <div class="grid grid-cols-2" style="gap: 1.5rem;">
            @foreach($bodies as $body)
            <div class="card">
                <div class="card-body" style="display: flex; gap: 1.25rem; align-items: flex-start;">
                    <div style="width: 56px; height: 56px; border-radius: 50%; background: {{ $body['warna'] }}; color: #fff; font-size: 1.5rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0;" aria-hidden="true">
                        <i class="{{ $body['icon'] }}"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1.05rem; font-weight: 600; margin-bottom: .5rem;">{{ $body['nama'] }}</h3>
                        <p class="text-muted" style="font-size: .9rem; line-height: 1.65; margin: 0;">{{ $body['desc'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="card mt-6" style="border-left: 5px solid var(--accent);">
            <div class="card-body">
                <h3 style="font-size: 1.05rem; color: var(--primary); margin-bottom: 0.4rem;">
                    <i class="fas fa-clipboard-list" style="margin-right: 0.4rem;" aria-hidden="true"></i>Panitia Khusus (Pansus) &amp; Panitia Kerja (Panja)
                </h3>
                <p class="text-muted" style="font-size: 0.9rem; margin-bottom: 0.75rem;">
                    Selain AKD tetap di atas, DPRD dapat membentuk Panitia Khusus (Pansus) atau Panitia Kerja (Panja) yang bersifat sementara untuk membahas Raperda tertentu atau melakukan pendalaman pengawasan isu strategis daerah.
                </p>
                <a href="{{ route('dokumen.index') }}" style="font-size: 0.875rem; font-weight: 600;">
                    Telusuri Risalah &amp; Laporan Persidangan <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
