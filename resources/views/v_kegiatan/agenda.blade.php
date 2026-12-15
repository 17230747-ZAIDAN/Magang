@extends('v_layouts.app')

@section('title', 'Agenda Kegiatan & Sidang DPRD')
@section('meta_description', 'Jadwal sidang paripurna, rapat komisi, rapat dengar pendapat, dan agenda kegiatan DPRD Kota Tangerang Selatan.')

@section('content')

@include('v_kegiatan._header', [
    'crumb'    => 'Agenda Kegiatan',
    'heading'  => 'Agenda Kegiatan & Sidang',
    'subtitle' => 'Jadwal resmi sidang paripurna, rapat komisi, rapat kerja, dan kunjungan kerja DPRD',
])

{{-- Ringkasan Agenda --}}
<section class="pt-8 pb-4 bg-soft">
    <div class="container">
        <div class="grid grid-cols-4">
            @foreach([
                ['fas fa-calendar-check', $summary['total'],     'Total Agenda Tercatat', 'var(--primary)'],
                ['fas fa-broadcast-tower', $summary['ongoing'],  'Sedang Berlangsung',    'var(--success)'],
                ['fas fa-clock',           $summary['scheduled'],'Terjadwal',             'var(--info)'],
                ['fas fa-check-circle',    $summary['completed'],'Selesai Dilaksanakan',  'var(--secondary)'],
            ] as [$icon, $count, $label, $color])
            <div class="card text-center">
                <div class="card-body">
                    <i class="{{ $icon }}" style="font-size: 2rem; color: {{ $color }};" aria-hidden="true"></i>
                    <div style="font-size: 2rem; font-weight: 700; color: {{ $color }}; margin: 0.35rem 0;">{{ $count }}</div>
                    <p class="text-muted" style="margin: 0; font-size: 0.875rem;">{{ $label }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Filter Periode & Pencarian --}}
<section class="pt-4 pb-4 bg-soft" style="border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
    <div class="container">
        <div class="filter-pills mb-4" role="navigation" aria-label="Filter periode agenda">
            @foreach([
                'semua'      => 'Semua Agenda',
                'hari-ini'   => 'Hari Ini',
                'minggu-ini' => 'Minggu Ini',
                'bulan-ini'  => 'Bulan Ini',
                'mendatang'  => 'Mendatang',
            ] as $key => $label)
            <a href="{{ route('kegiatan.agenda', array_merge(request()->except('page', 'periode'), ['periode' => $key])) }}"
               class="filter-pill {{ $periode === $key ? 'active' : '' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>

        <form action="{{ route('kegiatan.agenda') }}" method="GET">
            <input type="hidden" name="periode" value="{{ $periode }}">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label for="agendaSearch" style="display: block; margin-bottom: 0.4rem; font-weight: 500; font-size: 0.875rem;">Cari Agenda</label>
                    <input id="agendaSearch" type="text" name="search" value="{{ request('search') }}" placeholder="Judul rapat atau lokasi..." class="form-control">
                </div>
                <div>
                    <label for="agendaType" style="display: block; margin-bottom: 0.4rem; font-weight: 500; font-size: 0.875rem;">Jenis Kegiatan</label>
                    <select id="agendaType" name="type" class="form-control">
                        <option value="">Semua Jenis</option>
                        @foreach($types as $type)
                        <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="agendaCommission" style="display: block; margin-bottom: 0.4rem; font-weight: 500; font-size: 0.875rem;">Komisi</label>
                    <select id="agendaCommission" name="commission" class="form-control">
                        <option value="">Semua Komisi</option>
                        @foreach($commissions as $commission)
                        <option value="{{ $commission }}" {{ request('commission') === $commission ? 'selected' : '' }}>{{ $commission }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="agendaStatus" style="display: block; margin-bottom: 0.4rem; font-weight: 500; font-size: 0.875rem;">Status</label>
                    <select id="agendaStatus" name="status" class="form-control">
                        <option value="">Semua Status</option>
                        @foreach([
                            'ongoing'   => 'Sedang Berlangsung',
                            'scheduled' => 'Terjadwal',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                        ] as $val => $text)
                        <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $text }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter" aria-hidden="true"></i> Terapkan Filter
                </button>
                @if(request()->hasAny(['search', 'type', 'commission', 'status']) || $periode !== 'semua')
                <a href="{{ route('kegiatan.agenda') }}" class="btn btn-secondary">
                    <i class="fas fa-redo" aria-hidden="true"></i> Reset
                </a>
                @endif
            </div>
        </form>
    </div>
</section>

{{-- Daftar Agenda --}}
<section class="py-8">
    <div class="container">
        @if($agendas->count() > 0)
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.5rem;">
                <p class="text-muted" style="margin: 0;">
                    Menampilkan {{ $agendas->firstItem() }} – {{ $agendas->lastItem() }} dari {{ $agendas->total() }} agenda
                </p>
                <a href="{{ route('media.tv') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-tv" aria-hidden="true"></i> Siaran TV Parlemen
                </a>
            </div>

            <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2.5rem;">
                @foreach($agendas as $agenda)
                <article class="card">
                    <div class="card-body">
                        <div style="display: flex; gap: 1.5rem; align-items: flex-start; flex-wrap: wrap;">
                            <div style="min-width: 110px; padding: 0.75rem 1rem; background: var(--bg-soft); border-radius: var(--radius); text-align: center; border-left: 4px solid var(--primary);">
                                <div style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted);">{{ $agenda->formatted_date }}</div>
                                <div style="font-size: 1.35rem; font-weight: 700; color: var(--primary); margin: 0.15rem 0;">
                                    {{ $agenda->start_time->format('H:i') }}
                                </div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">WIB</div>
                            </div>

                            <div style="flex: 1; min-width: 240px;">
                                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.5rem;">
                                    <span class="badge badge-{{ $agenda->status_color }}">{{ $agenda->status_label }}</span>
                                    <span class="badge badge-accent">{{ $agenda->type }}</span>
                                    @if($agenda->commission)
                                    <span class="badge badge-primary">{{ $agenda->commission }}</span>
                                    @endif
                                </div>
                                <h2 style="font-size: 1.125rem; margin-bottom: 0.4rem;">{{ $agenda->title }}</h2>
                                @if($agenda->description)
                                <p class="text-muted" style="font-size: 0.9rem; margin-bottom: 0.6rem;">{{ $agenda->description }}</p>
                                @endif
                                <div style="display: flex; flex-wrap: wrap; gap: 1.25rem; font-size: 0.825rem; color: var(--text-muted);">
                                    <span><i class="far fa-clock" aria-hidden="true"></i> {{ $agenda->time_range }}</span>
                                    @if($agenda->location)
                                    <span><i class="fas fa-map-marker-alt" aria-hidden="true"></i> {{ $agenda->location }}</span>
                                    @endif
                                    @if($agenda->note)
                                    <span><i class="fas fa-sticky-note" aria-hidden="true"></i> {{ $agenda->note }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            <div style="display: flex; justify-content: center;">
                {{ $agendas->links() }}
            </div>
        @else
            <div class="card text-center" style="padding: 3rem 1.5rem;">
                <i class="fas fa-calendar-day" style="font-size: 3.5rem; color: var(--text-light); margin-bottom: 1rem;" aria-hidden="true"></i>
                <h2>Tidak Ada Agenda Ditemukan</h2>
                <p class="text-muted" style="max-width: 480px; margin: 0 auto 1.5rem;">
                    Belum ada jadwal kegiatan yang sesuai dengan filter periode atau kata kunci yang Anda pilih.
                </p>
                <a href="{{ route('kegiatan.agenda') }}" class="btn btn-primary">Lihat Semua Agenda</a>
            </div>
        @endif
    </div>
</section>

@endsection
