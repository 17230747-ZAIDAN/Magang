@extends('v_layouts.app')

@section('title', 'Fungsi Anggaran DPRD')
@section('meta_description', 'Pelaksanaan fungsi anggaran DPRD dalam pembahasan RAPBD, prioritas belanja daerah, dan transparansi pengelolaan keuangan daerah.')

@section('content')

@include('v_kegiatan._header', [
    'crumb'    => 'Fungsi Anggaran',
    'heading'  => 'Fungsi Anggaran (APBD & RAPBD)',
    'subtitle' => 'Pembahasan dan persetujuan anggaran daerah yang transparan, akuntabel, dan berpihak pada publik',
])

{{-- Statistik Anggaran --}}
<section class="pt-8 pb-6 bg-soft">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Ringkasan Kinerja Fungsi Anggaran</h2>
            <p class="text-muted">Indikator pengelolaan dan pengawasan Anggaran Pendapatan dan Belanja Daerah</p>
        </div>
        <div class="grid grid-cols-4">
            @foreach($stats as $stat)
            <div class="card text-center">
                <div class="card-body">
                    <i class="{{ $stat['icon'] }}" style="font-size: 2.25rem; color: {{ $stat['color'] }};" aria-hidden="true"></i>
                    <div style="font-size: 1.85rem; font-weight: 700; color: {{ $stat['color'] }}; margin: 0.45rem 0;">{{ $stat['value'] }}</div>
                    <p class="text-muted" style="margin: 0; font-size: 0.875rem;">{{ $stat['label'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Prioritas Alokasi Anggaran --}}
<section class="py-8">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Prioritas Sektor Belanja Daerah</h2>
            <p class="text-muted">Arah kebijakan penganggaran yang dikawal Badan Anggaran dan Komisi DPRD</p>
        </div>
        <div class="grid grid-cols-2" style="gap: 1.5rem;">
            @foreach($allocations as $item)
            <div class="card">
                <div class="card-body">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <h3 style="font-size: 1.05rem; margin: 0;">{{ $item['sektor'] }}</h3>
                        <span style="font-size: 1.15rem; font-weight: 700; color: {{ $item['warna'] }};">{{ $item['persen'] }}%</span>
                    </div>
                    <div class="progress-track mb-2" role="progressbar" aria-valuenow="{{ $item['persen'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $item['sektor'] }}">
                        <div class="progress-fill" style="width: {{ $item['persen'] }}%; background: {{ $item['warna'] }};"></div>
                    </div>
                    <p class="text-muted" style="font-size: 0.875rem; margin: 0;">{{ $item['keterangan'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Siklus Pembahasan APBD --}}
<section class="py-8 bg-soft">
    <div class="container">
        <div class="text-center mb-6">
            <h2>Tahapan Pembahasan APBD</h2>
            <p class="text-muted">Mekanisme penyusunan anggaran bersama Tim Anggaran Pemerintah Daerah (TAPD)</p>
        </div>
        <div class="grid grid-cols-4">
            @foreach($cycle as $index => [$title, $desc])
            <div class="card">
                <div class="card-body">
                    <span class="badge badge-primary mb-2">Tahap {{ $index + 1 }}</span>
                    <h3 style="font-size: 1rem; margin-bottom: 0.5rem;">{{ $title }}</h3>
                    <p class="text-muted" style="font-size: 0.875rem; margin: 0;">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@include('v_kegiatan._related', [
    'topic'        => 'Anggaran',
    'newsCategory' => 'Anggaran',
])

@if($relatedDocuments->count() > 0)
<section class="py-8 bg-soft">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;">
            <div>
                <h2 style="margin-bottom: 0.25rem;">Dokumen Laporan &amp; Risalah Terkait</h2>
                <p class="text-muted" style="margin: 0;">Laporan kinerja dan risalah persidangan yang dapat diunduh publik</p>
            </div>
            <a href="{{ route('dokumen.index') }}" class="btn btn-primary btn-sm">Semua Dokumen</a>
        </div>

        <div class="grid grid-cols-2" style="gap: 1.25rem;">
            @foreach($relatedDocuments as $doc)
            <div class="card">
                <div class="card-body" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
                    <div>
                        <span class="badge badge-accent mb-2">{{ $doc->type }}</span>
                        <h3 style="font-size: 1rem; margin-bottom: 0.4rem;">
                            <a href="{{ route('dokumen.show', $doc->slug) }}" style="color: var(--text);">{{ $doc->title }}</a>
                        </h3>
                        <p class="text-muted" style="font-size: 0.8rem; margin: 0;">
                            <i class="far fa-calendar" aria-hidden="true"></i> {{ $doc->formatted_document_date }}
                        </p>
                    </div>
                    <a href="{{ route('dokumen.show', $doc->slug) }}" class="btn btn-sm btn-secondary">Detail</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
