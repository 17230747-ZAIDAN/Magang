@extends('v_layouts.app')

@section('title', 'Fungsi Pengawasan DPRD')
@section('meta_description', 'Pelaksanaan fungsi pengawasan DPRD Kota Tangerang Selatan terhadap Perda, kebijakan pemerintah daerah, dan tindak lanjut aspirasi masyarakat.')

@section('content')

@include('v_kegiatan._header', [
    'crumb'    => 'Fungsi Pengawasan',
    'heading'  => 'Fungsi Pengawasan Daerah',
    'subtitle' => 'Mengawal pelaksanaan Peraturan Daerah, APBD, serta mutu pelayanan publik bagi masyarakat',
])

{{-- Statistik Pengawasan --}}
<section class="pt-8 pb-6 bg-soft">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Capaian Pengawasan DPRD</h2>
            <p class="text-muted">Aktivitas pengawasan komisi, rapat dengar pendapat, dan tindak lanjut pengaduan warga</p>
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

{{-- Instrumen Pengawasan --}}
<section class="py-8">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Mekanisme &amp; Instrumen Pengawasan</h2>
            <p class="text-muted">Saluran konstitusional yang digunakan dewan untuk mengawasi jalannya pemerintahan daerah</p>
        </div>
        <div class="grid grid-cols-2" style="gap: 1.5rem;">
            @foreach($instruments as $inst)
            <div class="card" style="border-left: 4px solid {{ $inst['warna'] }};">
                <div class="card-body" style="display: flex; gap: 1rem; align-items: flex-start;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: {{ $inst['warna'] }}; color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.25rem;" aria-hidden="true">
                        <i class="{{ $inst['icon'] }}"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1.05rem; margin-bottom: 0.4rem;">{{ $inst['judul'] }}</h3>
                        <p class="text-muted" style="font-size: 0.875rem; margin: 0;">{{ $inst['deskripsi'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Fokus Pengawasan Per Komisi --}}
<section class="py-8 bg-soft">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Fokus Pengawasan Komisi I–V</h2>
            <p class="text-muted">Pembagian bidang pengawasan strategis tiap komisi terhadap mitra kerja perangkat daerah</p>
        </div>
        <div class="data-table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Komisi</th>
                        <th>Bidang</th>
                        <th>Fokus Pengawasan Utama</th>
                        <th>Anggota</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($commissionOversight as [$komisi, $bidang, $fokus])
                    <tr>
                        <td><strong style="color: var(--primary);">{{ $komisi }}</strong></td>
                        <td>{{ $bidang }}</td>
                        <td>{{ $fokus }}</td>
                        <td style="white-space: nowrap;">
                            <a href="{{ route('anggota.commission', $komisi) }}" class="btn btn-sm btn-secondary">Lihat Anggota</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

@include('v_kegiatan._related', [
    'topic'        => 'Pengawasan',
    'newsCategory' => 'Pengawasan',
])

{{-- CTA Pengawasan / Aspirasi --}}
<section class="page-cta">
    <div class="container">
        <h2>Laporkan Masalah Layanan Publik atau Sampaikan Aspirasi</h2>
        <p>Masukan Anda membantu komisi terkait dalam mengawasi implementasi program pemerintah dan peraturan daerah.</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('aspirasi.create') }}" class="btn btn-white">
                <i class="fas fa-paper-plane" style="margin-right: 0.4rem;" aria-hidden="true"></i> Kirim Aspirasi
            </a>
            <a href="{{ route('aspirasi.track') }}" class="btn btn-outline-white">
                <i class="fas fa-search" style="margin-right: 0.4rem;" aria-hidden="true"></i> Lacak Status Aspirasi
            </a>
        </div>
    </div>
</section>

@endsection
