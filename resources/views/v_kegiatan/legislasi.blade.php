@extends('v_layouts.app')

@section('title', 'Fungsi Legislasi DPRD')
@section('meta_description', 'Pemantauan legislasi, daftar status Raperda/RUU, alur pembentukan peraturan daerah, dan kanal partisipasi masyarakat (Simasleg).')

@section('content')

@include('v_kegiatan._header', [
    'crumb'    => 'Fungsi Legislasi',
    'heading'  => 'Fungsi Legislasi & Pemantauan Raperda',
    'subtitle' => 'Pembentukan Peraturan Daerah yang transparan, partisipatif, dan responsif terhadap kebutuhan masyarakat',
])

{{-- Statistik Kinerja Legislasi (PRD F-11) --}}
<section class="pt-8 pb-6 bg-soft">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Statistik Kinerja Legislasi</h2>
            <p class="text-muted">Ringkasan capaian pembentukan peraturan daerah dan produk hukum</p>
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

{{-- Pemantauan Status Raperda (PRD F-10) --}}
<section class="py-8">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;">
            <div>
                <h2 style="margin-bottom: 0.25rem;">Pemantauan Status Raperda (Prolegda)</h2>
                <p class="text-muted" style="margin: 0;">Pantau tahapan pembahasan rancangan peraturan daerah yang sedang berjalan</p>
            </div>
            <a href="{{ route('dokumen.jdih') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-gavel" aria-hidden="true"></i> Database JDIH
            </a>
        </div>

        <form action="{{ route('kegiatan.legislasi') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1.5rem;">
            <div style="flex: 1; min-width: 240px;">
                <label for="billSearch" class="sr-only" style="position: absolute; width: 1px; height: 1px; overflow: hidden;">Cari judul Raperda</label>
                <input id="billSearch" type="text" name="search" value="{{ $search }}" placeholder="Cari judul Raperda atau komisi..." class="form-control">
            </div>
            <div style="min-width: 220px;">
                <label for="billStage" class="sr-only" style="position: absolute; width: 1px; height: 1px; overflow: hidden;">Filter tahap</label>
                <select id="billStage" name="tahap" class="form-control">
                    <option value="">Semua Tahapan</option>
                    @foreach($stages as $stage)
                    <option value="{{ $stage }}" {{ $selectedStage === $stage ? 'selected' : '' }}>{{ $stage }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Filter</button>
            @if($search !== '' || $selectedStage !== '')
            <a href="{{ route('kegiatan.legislasi') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        @if($bills->count() > 0)
        <div class="data-table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Judul Raperda / Perda</th>
                        <th>Pengusul</th>
                        <th>Alat Kelengkapan</th>
                        <th>Tahap Pembahasan</th>
                        <th>Progres</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bills as $bill)
                    <tr>
                        <td>
                            <div style="font-weight: 600; color: var(--text);">{{ $bill['judul'] }}</div>
                            <div class="text-muted" style="font-size: 0.78rem;">Program Legislasi {{ $bill['tahun'] }}</div>
                        </td>
                        <td>{{ $bill['inisiasi'] }}</td>
                        <td>{{ $bill['alat_kelengkapan'] }}</td>
                        <td><span class="badge {{ $bill['badge'] }}">{{ $bill['tahap'] }}</span></td>
                        <td style="min-width: 130px;">
                            <div class="progress-track" role="progressbar" aria-valuenow="{{ $bill['progres'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progres {{ $bill['judul'] }}">
                                <div class="progress-fill" style="width: {{ $bill['progres'] }}%; background: var(--primary);"></div>
                            </div>
                            <span class="text-muted" style="font-size: 0.78rem;">{{ $bill['progres'] }}%</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="card text-center" style="padding: 2.5rem;">
            <p class="text-muted" style="margin-bottom: 1rem;">Tidak ada Raperda yang cocok dengan filter Anda.</p>
            <a href="{{ route('kegiatan.legislasi') }}" class="btn btn-primary btn-sm">Tampilkan Semua Raperda</a>
        </div>
        @endif
    </div>
</section>

{{-- Alur Pembentukan Perda --}}
<section class="py-8 bg-soft">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Alur Pembentukan Peraturan Daerah</h2>
            <p class="text-muted">Tahapan penyusunan regulasi daerah bersama Kepala Daerah dan masyarakat</p>
        </div>
        <div class="grid grid-cols-4">
            @foreach($stagesProcess as [$num, $title, $desc])
            <div class="card">
                <div class="card-body">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary); color: #fff; font-weight: 700; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                        {{ $num }}
                    </div>
                    <h3 style="font-size: 1rem; margin-bottom: 0.5rem;">{{ $title }}</h3>
                    <p class="text-muted" style="font-size: 0.875rem; margin: 0;">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@include('v_kegiatan._related', [
    'topic'        => 'Legislasi',
    'newsCategory' => 'Legislasi',
])

{{-- Simasleg / Partisipasi Masyarakat (PRD F-14) --}}
<section class="page-cta">
    <div class="container">
        <h2>Partisipasi Masyarakat dalam Pembentukan Perda (Simasleg)</h2>
        <p>Punya masukan, kajian, atau usulan terhadap rancangan peraturan daerah yang sedang dibahas? Sampaikan melalui kanal aspirasi resmi DPRD.</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('aspirasi.create') }}" class="btn btn-white">
                <i class="fas fa-comment-dots" style="margin-right: 0.4rem;" aria-hidden="true"></i> Berikan Masukan Raperda
            </a>
            <a href="{{ route('dokumen.jdih') }}" class="btn btn-outline-white">
                <i class="fas fa-book" style="margin-right: 0.4rem;" aria-hidden="true"></i> Lihat Peraturan di JDIH
            </a>
        </div>
    </div>
</section>

@endsection
