@extends('v_layouts.app')

@section('title', 'Sejarah DPRD Kota Tangerang Selatan')
@section('meta_description', 'Sejarah pembentukan dan perkembangan DPRD Kota Tangerang Selatan sejak terbentuknya Kota Tangerang Selatan hingga saat ini.')

@section('content')

@include('v_tentang._header', [
    'crumb'    => 'Sejarah',
    'heading'  => 'Sejarah DPRD Kota Tangerang Selatan',
    'subtitle' => 'Perjalanan legislatif rakyat Tangerang Selatan dari masa ke masa',
])

{{-- Intro --}}
<section class="pt-8 pb-6">
    <div class="container">
        <div class="grid grid-cols-2" style="gap: 3rem; align-items: center;">
            <div>
                <h2 style="margin-bottom: 1rem;">Lahirnya Kota Tangerang Selatan</h2>
                <p style="line-height: 1.8; margin-bottom: 1rem; color: var(--text-muted);">
                    Kota Tangerang Selatan terbentuk pada <strong>26 November 2008</strong> berdasarkan Undang-Undang Nomor 51 Tahun 2008 tentang Pembentukan Kota Tangerang Selatan di Provinsi Banten. Pemekaran ini memisahkan wilayah selatan Kabupaten Tangerang menjadi daerah otonom tersendiri.
                </p>
                <p style="line-height: 1.8; margin-bottom: 1rem; color: var(--text-muted);">
                    Seiring dengan terbentuknya kota baru ini, dibentuklah Dewan Perwakilan Rakyat Daerah (DPRD) Kota Tangerang Selatan sebagai lembaga legislatif yang mewakili kepentingan masyarakat di tujuh kecamatan: Ciputat, Ciputat Timur, Pamulang, Pondok Aren, Serpong, Serpong Utara, dan Setu.
                </p>
                <p style="line-height: 1.8; color: var(--text-muted); margin-bottom: 0;">
                    Sejak saat itu, DPRD Kota Tangerang Selatan telah memainkan peran penting dalam membentuk landasan hukum, mengawasi jalannya pemerintahan, serta menjadi jembatan antara pemerintah dan masyarakat.
                </p>
            </div>
            <div class="card" style="background: var(--primary); color: #fff; padding: 2rem; border-color: var(--primary);">
                <div style="text-align: center; margin-bottom: 1.5rem;" aria-hidden="true">
                    <i class="fas fa-landmark" style="font-size: 4rem; opacity: .85;"></i>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; text-align: center;">
                    @foreach($highlights as [$num, $label])
                    <div>
                        <div style="font-size: 2rem; font-weight: 700;">{{ $num }}</div>
                        <div style="font-size: .85rem; opacity: .9;">{{ $label }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Timeline --}}
<section class="py-8 bg-soft">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Linimasa Perjalanan DPRD</h2>
            <p class="text-muted">Tonggak-tonggak penting dalam sejarah legislatif Kota Tangerang Selatan</p>
        </div>

        <div class="timeline">
            @foreach($milestones as $milestone)
            <div class="timeline-item timeline-item--{{ $milestone['sisi'] }}">
                <div class="timeline-dot" aria-hidden="true"></div>
                <div class="card timeline-card">
                    <div class="card-body">
                        <span class="badge badge-primary" style="border-radius: 20px; margin-bottom: .5rem;">{{ $milestone['tahun'] }}</span>
                        <h3 style="font-size: 1.05rem; font-weight: 600; margin-bottom: .5rem;">{{ $milestone['judul'] }}</h3>
                        <p class="text-muted" style="font-size: .875rem; line-height: 1.6; margin: 0;">{{ $milestone['deskripsi'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Periode Kepemimpinan --}}
<section class="py-8">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Ketua DPRD dari Masa ke Masa</h2>
            <p class="text-muted">Kepemimpinan legislatif dari Periode I hingga Periode IV</p>
        </div>
        <div class="grid grid-cols-4">
            @foreach($pastChairpersons as $chair)
            <div class="card text-center">
                <div class="card-body">
                    <div style="width: 72px; height: 72px; border-radius: 50%; background: var(--primary); color: #fff; font-size: 1.75rem; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;" aria-hidden="true">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <span style="font-size: .75rem; background: var(--bg-soft); padding: .2rem .6rem; border-radius: 20px; color: var(--text-muted); font-weight: 600;">{{ $chair['periode'] }}</span>
                    <h3 style="font-size: .95rem; font-weight: 600; margin: .5rem 0 .25rem;">{{ $chair['nama'] }}</h3>
                    <p class="text-muted" style="font-size: .85rem; margin-bottom: .25rem;">Fraksi {{ $chair['fraksi'] }}</p>
                    <p style="font-size: .8rem; color: #8A6D0B; font-weight: 600; margin: 0;">{{ $chair['masa'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Dasar Hukum --}}
<section class="py-8 bg-soft">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Dasar Hukum Pembentukan</h2>
            <p class="text-muted">Landasan konstitusional dan peraturan perundang-undangan yang mengatur kedudukan DPRD</p>
        </div>
        <div class="grid grid-cols-2" style="gap: 1.5rem;">
            @foreach($legalBases as [$nomor, $tentang])
            <div class="card">
                <div class="card-body" style="display: flex; gap: 1rem; align-items: flex-start;">
                    <div style="color: var(--primary); font-size: 1.5rem; flex-shrink: 0; margin-top: .1rem;" aria-hidden="true">
                        <i class="fas fa-scroll"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1rem; font-weight: 600; margin: 0 0 .25rem;">{{ $nomor }}</h3>
                        <p class="text-muted" style="font-size: .875rem; margin: 0;">{{ $tentang }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-6">
            <a href="{{ route('dokumen.jdih') }}" class="btn btn-primary">
                <i class="fas fa-gavel" style="margin-right: .4rem;" aria-hidden="true"></i> Telusuri Produk Hukum di JDIH
            </a>
        </div>
    </div>
</section>

@endsection
