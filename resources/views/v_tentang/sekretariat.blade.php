@extends('v_layouts.app')

@section('title', 'Sekretariat Jenderal DPRD Kota Tangerang Selatan')
@section('meta_description', 'Sekretariat DPRD Kota Tangerang Selatan — struktur organisasi, tugas pokok, fungsi, dan layanan administratif yang mendukung kinerja dewan.')

@section('content')

@include('v_tentang._header', [
    'crumb'    => 'Sekretariat Jenderal',
    'heading'  => 'Sekretariat DPRD',
    'subtitle' => 'Lembaga penunjang yang memberikan dukungan administratif, teknis, dan keahlian kepada DPRD',
])

{{-- Intro --}}
<section class="pt-8 pb-6">
    <div class="container">
        <div class="grid grid-cols-2" style="gap: 3rem; align-items: flex-start;">
            <div>
                <h2 style="margin-bottom: 1rem;">Tentang Sekretariat DPRD</h2>
                <p style="line-height: 1.8; color: var(--text-muted); margin-bottom: 1rem;">
                    Sekretariat DPRD Kota Tangerang Selatan adalah unsur pelayanan administrasi dan pemberian dukungan terhadap tugas dan fungsi DPRD. Dibentuk berdasarkan Peraturan Pemerintah Nomor 18 Tahun 2016 tentang Perangkat Daerah, Sekretariat DPRD dipimpin oleh seorang <strong>Sekretaris DPRD</strong> yang bertanggung jawab kepada Pimpinan DPRD dan secara administratif berkoordinasi dengan Sekretaris Daerah.
                </p>
                <p style="line-height: 1.8; color: var(--text-muted); margin-bottom: 1.25rem;">
                    Sebagai organisasi pendukung, Sekretariat DPRD memastikan seluruh kebutuhan operasional dewan—mulai dari penyusunan agenda sidang, pengelolaan dokumen hukum dan risalah, pendampingan rapat, hingga publikasi dan layanan informasi publik (PPID)—berjalan transparan dan profesional.
                </p>
                <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                    <a href="{{ route('dokumen.index') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-folder-open" style="margin-right: .35rem;" aria-hidden="true"></i> Arsip &amp; Dokumen Publik
                    </a>
                    <a href="{{ route('aspirasi.create') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-paper-plane" style="margin-right: .35rem;" aria-hidden="true"></i> Layanan Aspirasi / PPID
                    </a>
                </div>
            </div>
            <div class="card" style="border-top: 4px solid var(--accent);">
                <div class="card-body">
                    <h2 style="font-size: 1.1rem; color: var(--primary); border-bottom: 1px solid var(--border); padding-bottom: .75rem; margin-bottom: 1rem;">
                        <i class="fas fa-user-shield" style="margin-right: .4rem;" aria-hidden="true"></i>Pimpinan Sekretariat
                    </h2>
                    @foreach($leaders as [$jabatan, $nama, $icon])
                    <div style="display: flex; align-items: center; gap: .75rem; padding: .6rem 0; {{ !$loop->last ? 'border-bottom: 1px solid var(--border);' : '' }}">
                        <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--primary); color: #fff; display: flex; align-items: center; justify-content: center; font-size: .9rem; flex-shrink: 0;" aria-hidden="true">
                            <i class="{{ $icon }}"></i>
                        </div>
                        <div>
                            <div style="font-size: .9rem; font-weight: 600;">{{ $nama }}</div>
                            <div style="font-size: .8rem; color: var(--text-muted);">{{ $jabatan }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Tugas & Fungsi --}}
<section class="py-8 bg-soft">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Tugas Pokok dan Fungsi</h2>
        </div>
        <div class="grid grid-cols-2" style="gap: 1.5rem;">
            @foreach($duties as $duty)
            <div class="card">
                <div class="card-body">
                    <h3 style="font-size: 1.05rem; color: {{ $duty['warna'] }}; display: flex; align-items: center; gap: .5rem; border-bottom: 2px solid {{ $duty['warna'] }}; padding-bottom: .5rem; margin-bottom: 1rem;">
                        <i class="{{ $duty['icon'] }}" aria-hidden="true"></i> {{ $duty['judul'] }}
                    </h3>
                    <ul style="list-style: none; padding: 0; line-height: 2.1; margin-bottom: 0;">
                        @foreach($duty['items'] as $item)
                        <li style="display: flex; align-items: flex-start; gap: .5rem; font-size: .875rem;">
                            <i class="fas fa-check-circle" style="color: {{ $duty['warna'] }}; margin-top: .3rem; flex-shrink: 0;" aria-hidden="true"></i>
                            <span>{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Struktur Organisasi --}}
<section class="py-8">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Struktur Organisasi</h2>
            <p class="text-muted">Susunan organisasi Sekretariat DPRD Kota Tangerang Selatan</p>
        </div>

        {{-- Sekretaris --}}
        <div style="display: flex; justify-content: center; margin-bottom: 1rem;">
            <div class="card text-center" style="border-top: 4px solid var(--primary); min-width: 260px;">
                <div class="card-body">
                    <div style="width: 56px; height: 56px; border-radius: 50%; background: var(--primary); color: #fff; font-size: 1.5rem; display: flex; align-items: center; justify-content: center; margin: 0 auto .75rem;" aria-hidden="true">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3 style="font-size: 1rem; margin-bottom: .2rem;">Sekretaris DPRD</h3>
                    <p class="text-muted" style="font-size: .85rem; margin: 0;">Drs. H. Wahyudin, M.Si.</p>
                </div>
            </div>
        </div>

        {{-- Garis ke bawah --}}
        <div style="display: flex; justify-content: center; margin-bottom: 1rem;" aria-hidden="true">
            <div style="width: 2px; height: 32px; background: var(--border);"></div>
        </div>

        {{-- Bagian-bagian --}}
        <div class="grid grid-cols-4">
            @foreach($divisions as [$nama, $icon, $warna])
            <div class="card text-center">
                <div class="card-body">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background: {{ $warna }}; color: #fff; font-size: 1.25rem; display: flex; align-items: center; justify-content: center; margin: 0 auto .75rem;" aria-hidden="true">
                        <i class="{{ $icon }}"></i>
                    </div>
                    <h3 style="font-size: .925rem; font-weight: 600; margin: 0;">{{ $nama }}</h3>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Jam Layanan --}}
<section class="py-8 bg-soft">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Jam Layanan &amp; Kontak</h2>
        </div>
        <div class="grid grid-cols-3" style="gap: 1.5rem;">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-clock" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 1rem;" aria-hidden="true"></i>
                    <h3>Jam Kerja</h3>
                    <table style="width: 100%; font-size: .875rem; border-collapse: collapse; margin-top: .5rem; text-align: left;">
                        @foreach($officeHours as [$hari, $jam])
                        <tr>
                            <td style="padding: .4rem 0; color: var(--text-muted);">{{ $hari }}</td>
                            <td style="padding: .4rem 0; font-weight: 500; text-align: right;">{{ $jam }}</td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-map-marker-alt" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 1rem;" aria-hidden="true"></i>
                    <h3>Alamat Kantor</h3>
                    <p class="text-muted" style="font-size: .875rem; line-height: 1.7; margin-bottom: 0;">
                        Jl. Raya Serpong No.1, Setu,<br>Kec. Setu, Kota Tangerang Selatan,<br>Banten 15314
                    </p>
                </div>
            </div>
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-phone-alt" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 1rem;" aria-hidden="true"></i>
                    <h3>Kontak</h3>
                    <ul style="list-style: none; padding: 0; font-size: .875rem; line-height: 2.1; text-align: left; margin-bottom: 0;">
                        <li><i class="fas fa-phone" style="color: var(--primary); width: 1.25rem;" aria-hidden="true"></i> (021) 7562233</li>
                        <li><i class="fas fa-fax" style="color: var(--primary); width: 1.25rem;" aria-hidden="true"></i> (021) 5715.245</li>
                        <li><i class="fas fa-envelope" style="color: var(--primary); width: 1.25rem;" aria-hidden="true"></i> sekretariat@dprd-tangsel.go.id</li>
                        <li><i class="fas fa-globe" style="color: var(--primary); width: 1.25rem;" aria-hidden="true"></i> dprd-tangsel.go.id</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA Aspirasi --}}
<section class="tentang-cta">
    <div class="container">
        <h2>Ada Pertanyaan atau Aspirasi?</h2>
        <p>Sekretariat DPRD siap membantu menyampaikan aspirasi dan permohonan informasi publik Anda kepada alat kelengkapan dewan yang tepat.</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('kontak') }}" class="btn btn-outline-white">
                <i class="fas fa-envelope" style="margin-right: .4rem;" aria-hidden="true"></i> Hubungi Kami
            </a>
            <a href="{{ route('aspirasi.create') }}" class="btn btn-white">
                <i class="fas fa-comment-dots" style="margin-right: .4rem;" aria-hidden="true"></i> Sampaikan Aspirasi
            </a>
        </div>
    </div>
</section>

@endsection
