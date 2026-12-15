{{-- Reusable Related News & Agenda/Document Section for Kegiatan --}}
@if(($relatedNews ?? collect())->count() > 0)
<section class="py-8">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;">
            <div>
                <h2 style="margin-bottom: 0.25rem;">Berita Terkait {{ $topic }}</h2>
                <p class="text-muted" style="margin: 0;">Publikasi terbaru seputar kegiatan {{ strtolower($topic) }} DPRD</p>
            </div>
            <a href="{{ route('berita.index', ['category' => $newsCategory]) }}" class="btn btn-secondary btn-sm">
                Semua Berita {{ $topic }}
            </a>
        </div>

        <div class="grid grid-cols-3">
            @foreach($relatedNews as $news)
            <a href="{{ route('berita.show', $news->slug) }}" class="card" style="text-decoration: none;">
                @if($news->image)
                <img src="{{ asset($news->image) }}" alt="{{ $news->title }}" class="card-img" loading="lazy">
                @else
                <div class="card-img" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); display: flex; align-items: center; justify-content: center;" aria-hidden="true">
                    <i class="fas fa-newspaper" style="font-size: 2.5rem; color: rgba(255,255,255,0.6);"></i>
                </div>
                @endif
                <div class="card-body">
                    <div class="card-meta mb-2">
                        <span><i class="far fa-calendar" aria-hidden="true"></i> {{ $news->formatted_date }}</span>
                        <span class="badge badge-primary">{{ $news->category }}</span>
                    </div>
                    <h3 class="card-title">{{ $news->title }}</h3>
                    <p class="card-text">{{ $news->excerpt }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(isset($relatedAgendas) && $relatedAgendas->count() > 0)
<section class="py-8 bg-soft">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;">
            <div>
                <h2 style="margin-bottom: 0.25rem;">Agenda Terkait {{ $topic }}</h2>
                <p class="text-muted" style="margin: 0;">Jadwal rapat dan kegiatan terbaru yang relevan</p>
            </div>
            <a href="{{ route('kegiatan.agenda') }}" class="btn btn-primary btn-sm">Lihat Semua Agenda</a>
        </div>

        <div class="grid grid-cols-2" style="gap: 1.25rem;">
            @foreach($relatedAgendas as $item)
            <div class="card">
                <div class="card-body">
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 0.6rem;">
                        <span class="badge badge-{{ $item->status_color }}">{{ $item->status_label }}</span>
                        <span class="badge badge-accent">{{ $item->type }}</span>
                        @if($item->commission)
                        <span class="badge badge-primary">{{ $item->commission }}</span>
                        @endif
                    </div>
                    <h3 style="font-size: 1rem; margin-bottom: 0.5rem;">{{ $item->title }}</h3>
                    <div style="display: flex; flex-wrap: wrap; gap: 1rem; font-size: 0.825rem; color: var(--text-muted);">
                        <span><i class="far fa-calendar" aria-hidden="true"></i> {{ $item->formatted_date }}</span>
                        <span><i class="far fa-clock" aria-hidden="true"></i> {{ $item->time_range }}</span>
                        @if($item->location)
                        <span><i class="fas fa-map-marker-alt" aria-hidden="true"></i> {{ $item->location }}</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
