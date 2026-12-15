<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Aspiration;
use App\Models\Document;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class KegiatanController extends Controller
{
    /**
     * Display parliamentary agendas & meeting schedule (F-12).
     */
    public function agenda(Request $request)
    {
        $periode = $request->input('periode', 'semua');
        $summary = [
            'total' => 0,
            'ongoing' => 0,
            'scheduled' => 0,
            'completed' => 0,
        ];
        $types = collect();
        $commissions = collect();

        if (!Schema::hasTable('agendas')) {
            $agendas = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10);

            return view('v_kegiatan.agenda', compact(
                'agendas',
                'summary',
                'types',
                'commissions',
                'periode'
            ));
        }

        $summary = [
            'total' => Agenda::count(),
            'ongoing' => Agenda::byStatus('ongoing')->count(),
            'scheduled' => Agenda::byStatus('scheduled')->count(),
            'completed' => Agenda::byStatus('completed')->count(),
        ];

        $query = Agenda::query();

        match ($periode) {
            'hari-ini' => $query->today(),
            'minggu-ini' => $query->thisWeek(),
            'bulan-ini' => $query->thisMonth(),
            'mendatang' => $query->upcoming(),
            default => null,
        };

        if ($request->filled('type')) {
            $query->byType($request->string('type')->toString());
        }

        if ($request->filled('status')) {
            $query->byStatus($request->string('status')->toString());
        }

        if ($request->filled('commission')) {
            $query->byCommission($request->string('commission')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($periode !== 'mendatang') {
            $query->orderBy('start_time', 'desc');
        }

        $agendas = $query->paginate(10)->withQueryString();

        $types = Agenda::distinct()->orderBy('type')->pluck('type');
        $commissions = Agenda::whereNotNull('commission')
            ->distinct()
            ->orderBy('commission')
            ->pluck('commission');

        return view('v_kegiatan.agenda', compact(
            'agendas',
            'summary',
            'types',
            'commissions',
            'periode'
        ));
    }

    /**
     * Display Fungsi Legislasi & Pemantauan Raperda (F-10, F-11, F-14).
     */
    public function legislasi(Request $request)
    {
        $selectedStage = $request->input('tahap', '');
        $search = trim((string) $request->input('search', ''));

        $documentsCount = $this->safeCount('documents', fn () => Document::published()->whereIn('type', ['UU', 'Peraturan DPR'])->count());
        $newsCount = $this->safeCount('news', fn () => News::published()->byCategory('Legislasi')->count());

        $stats = [
            ['icon' => 'fas fa-check-double', 'value' => '12', 'label' => 'Perda Ditetapkan', 'color' => 'var(--primary)'],
            ['icon' => 'fas fa-tasks', 'value' => '8', 'label' => 'Raperda Dalam Pembahasan', 'color' => '#8A6D0B'],
            ['icon' => 'fas fa-book-open', 'value' => (string) ($documentsCount ?: 17), 'label' => 'Produk Hukum di JDIH', 'color' => '#1E6B43'],
            ['icon' => 'fas fa-newspaper', 'value' => (string) $newsCount, 'label' => 'Publikasi Legislasi', 'color' => '#6D28D9'],
        ];

        $bills = collect([
            [
                'judul' => 'Raperda Penyelenggaraan Transportasi & Mobilitas Perkotaan',
                'inisiasi' => 'Inisiatif DPRD',
                'alat_kelengkapan' => 'Komisi III',
                'tahap' => 'Pembahasan Tk. I',
                'progres' => 65,
                'badge' => 'badge-primary',
                'tahun' => '2026',
            ],
            [
                'judul' => 'Raperda Pengelolaan Sampah Berbasis Ekonomi Sirkular',
                'inisiasi' => 'Usulan Pemerintah Daerah',
                'alat_kelengkapan' => 'Bapemperda / Pansus',
                'tahap' => 'Harmonisasi',
                'progres' => 80,
                'badge' => 'badge-accent',
                'tahun' => '2026',
            ],
            [
                'judul' => 'Raperda Perlindungan & Pemberdayaan UMKM Lokal',
                'inisiasi' => 'Inisiatif DPRD',
                'alat_kelengkapan' => 'Komisi II',
                'tahap' => 'Persetujuan Bersama',
                'progres' => 95,
                'badge' => 'badge-success',
                'tahun' => '2026',
            ],
            [
                'judul' => 'Raperda Sistem Pemerintahan Berbasis Elektronik (SPBE)',
                'inisiasi' => 'Inisiatif DPRD',
                'alat_kelengkapan' => 'Komisi V',
                'tahap' => 'Perencanaan / Prolegda',
                'progres' => 30,
                'badge' => 'badge-info',
                'tahun' => '2026',
            ],
            [
                'judul' => 'Raperda Penyelenggaraan Pendidikan Inklusif Daerah',
                'inisiasi' => 'Inisiatif DPRD',
                'alat_kelengkapan' => 'Komisi IV',
                'tahap' => 'Pembahasan Tk. I',
                'progres' => 55,
                'badge' => 'badge-primary',
                'tahun' => '2026',
            ],
            [
                'judul' => 'Perda Perubahan Retribusi Jasa Umum Daerah',
                'inisiasi' => 'Usulan Pemerintah Daerah',
                'alat_kelengkapan' => 'Komisi II',
                'tahap' => 'Diundangkan',
                'progres' => 100,
                'badge' => 'badge-secondary',
                'tahun' => '2025',
            ],
        ]);

        $stages = $bills->pluck('tahap')->unique()->values();

        if ($selectedStage !== '') {
            $bills = $bills->filter(fn ($bill) => $bill['tahap'] === $selectedStage);
        }

        if ($search !== '') {
            $bills = $bills->filter(function ($bill) use ($search) {
                return str_contains(mb_strtolower($bill['judul']), mb_strtolower($search))
                    || str_contains(mb_strtolower($bill['alat_kelengkapan']), mb_strtolower($search));
            });
        }

        $stagesProcess = [
            ['1', 'Perencanaan (Prolegda)', 'Penyusunan daftar prioritas Raperda tahunan bersama pemerintah daerah melalui Bapemperda.'],
            ['2', 'Penyusunan & Harmonisasi', 'Penyiapan naskah akademik, draf Raperda, dan uji publik untuk menyerap masukan masyarakat.'],
            ['3', 'Pembahasan Tingkat I', 'Pembahasan mendalam oleh Komisi atau Panitia Khusus (Pansus) bersama perangkat daerah terkait.'],
            ['4', 'Persetujuan & Pengundangan', 'Pengambilan keputusan dalam Rapat Paripurna dan evaluasi gubernur sebelum resmi diundangkan.'],
        ];

        $relatedNews = $this->getRelatedNews('Legislasi', 3);
        $relatedAgendas = $this->getRelatedAgendas(['Sidang Paripurna', 'Rapat Komisi'], 4);

        return view('v_kegiatan.legislasi', compact(
            'stats',
            'bills',
            'stages',
            'selectedStage',
            'search',
            'stagesProcess',
            'relatedNews',
            'relatedAgendas'
        ));
    }

    /**
     * Display Fungsi Anggaran (F-11).
     */
    public function anggaran()
    {
        $stats = [
            ['icon' => 'fas fa-wallet', 'value' => 'Rp 4,68 T', 'label' => 'APBD Kota TA 2026', 'color' => 'var(--primary)'],
            ['icon' => 'fas fa-chart-pie', 'value' => '91,4%', 'label' => 'Proyeksi Serapan Program', 'color' => '#1E6B43'],
            ['icon' => 'fas fa-balance-scale', 'value' => '100%', 'label' => 'Dokumen Anggaran Terbuka', 'color' => '#8A6D0B'],
            ['icon' => 'fas fa-sync-alt', 'value' => '2x', 'label' => 'Pembahasan APBD & Perubahan', 'color' => '#6D28D9'],
        ];

        $allocations = [
            ['sektor' => 'Pendidikan & Pengembangan SDM', 'persen' => 28, 'warna' => '#0B3C6F', 'keterangan' => 'Peningkatan sarana sekolah, beasiswa daerah, dan kesejahteraan tenaga pendidik.'],
            ['sektor' => 'Kesehatan & Jaminan Sosial', 'persen' => 22, 'warna' => '#1E6B43', 'keterangan' => 'Layanan RSUD, puskesmas, pencegahan stunting, dan jaminan kesehatan warga.'],
            ['sektor' => 'Infrastruktur, Tata Ruang & Lingkungan', 'persen' => 26, 'warna' => '#8A6D0B', 'keterangan' => 'Pengendalian banjir, jalan kota, transportasi publik, dan pengelolaan persampahan.'],
            ['sektor' => 'Ekonomi Kerakyatan & Layanan Digital', 'persen' => 24, 'warna' => '#6D28D9', 'keterangan' => 'Pemberdayaan UMKM, koperasi, pasar daerah, serta digitalisasi layanan publik.'],
        ];

        $cycle = [
            ['KUA & PPAS', 'Pembahasan Kebijakan Umum Anggaran serta Prioritas dan Plafon Anggaran Sementara antara Banggar dan TAPD.'],
            ['Nota Keuangan RAPBD', 'Penyampaian rancangan APBD oleh kepala daerah dalam Rapat Paripurna serta pandangan umum fraksi-fraksi.'],
            ['Pembahasan Komisi & Banggar', 'Pendalaman rencana kerja dan anggaran tiap perangkat daerah bersama komisi mitra kerja.'],
            ['Persetujuan & Evaluasi', 'Pengesahan Raperda APBD dalam Rapat Paripurna serta tindak lanjut hasil evaluasi provinsi.'],
        ];

        $relatedNews = $this->getRelatedNews('Anggaran', 3);
        $relatedDocuments = $this->getRelatedDocuments(['Laporan Kinerja', 'Risalah'], 4);

        return view('v_kegiatan.anggaran', compact(
            'stats',
            'allocations',
            'cycle',
            'relatedNews',
            'relatedDocuments'
        ));
    }

    /**
     * Display Fungsi Pengawasan (F-11).
     */
    public function pengawasan()
    {
        $rdpCount = $this->safeCount('agendas', fn () => Agenda::byType('Rapat Dengar Pendapat')->count());
        $kunjunganCount = $this->safeCount('agendas', fn () => Agenda::byType('Kunjungan Kerja')->count());
        $aspirationsCount = $this->safeCount('aspirations', fn () => Aspiration::count());

        $stats = [
            ['icon' => 'fas fa-comments', 'value' => (string) ($rdpCount ?: 24), 'label' => 'Rapat Dengar Pendapat', 'color' => 'var(--primary)'],
            ['icon' => 'fas fa-hard-hat', 'value' => (string) ($kunjunganCount ?: 14), 'label' => 'Pengawasan Lapangan', 'color' => '#1E6B43'],
            ['icon' => 'fas fa-clipboard-check', 'value' => '45', 'label' => 'Rekomendasi Kebijakan', 'color' => '#8A6D0B'],
            ['icon' => 'fas fa-inbox', 'value' => (string) $aspirationsCount, 'label' => 'Aspirasi Diterima Portal', 'color' => '#6D28D9'],
        ];

        $instruments = [
            [
                'icon' => 'fas fa-users-cog',
                'judul' => 'Rapat Kerja & Evaluasi OPD',
                'warna' => 'var(--primary)',
                'deskripsi' => 'Evaluasi berkala capaian program kerja, realisasi anggaran, dan kepatuhan regulasi bersama dinas mitra kerja.',
            ],
            [
                'icon' => 'fas fa-bullhorn',
                'judul' => 'Rapat Dengar Pendapat Umum (RDPU)',
                'warna' => '#1E6B43',
                'deskripsi' => 'Forum terbuka untuk mendengarkan masukan warga, akademisi, komunitas, dan pelaku usaha atas kebijakan publik.',
            ],
            [
                'icon' => 'fas fa-map-marked-alt',
                'judul' => 'Kunjungan Kerja & Sidak Lapangan',
                'warna' => '#8A6D0B',
                'deskripsi' => 'Peninjauan langsung ke proyek infrastruktur, sekolah, fasilitas kesehatan, dan pelayanan publik di 7 kecamatan.',
            ],
            [
                'icon' => 'fas fa-gavel',
                'judul' => 'Hak Interpelasi & Angket',
                'warna' => '#6D28D9',
                'deskripsi' => 'Hak konstitusional DPRD untuk meminta keterangan resmi atau melakukan penyelidikan terhadap kebijakan strategis daerah.',
            ],
        ];

        $commissionOversight = [
            ['Komisi I', 'Pemerintahan, Hukum & Kependudukan', 'Kualitas layanan Dukcapil, penegakan Perda oleh Satpol PP, dan tata kelola aparatur.'],
            ['Komisi II', 'Keuangan, Pendapatan & UMKM', 'Optimalisasi PAD, transparansi belanja daerah, dan stabilitas harga bahan pokok.'],
            ['Komisi III', 'Infrastruktur & Lingkungan Hidup', 'Progres drainase pengendali banjir, jalan kota, pengelolaan sampah, dan ruang terbuka hijau.'],
            ['Komisi IV', 'Pendidikan, Kesehatan & Sosial', 'PPDB yang berkeadilan, kualitas layanan RSUD/puskesmas, serta bantuan sosial tepat sasaran.'],
            ['Komisi V', 'Teknologi Informasi & Kebencanaan', 'Keamanan data layanan publik digital, akses internet warga, dan kesiapsiagaan BPBD/Damkar.'],
        ];

        $relatedNews = $this->getRelatedNews('Pengawasan', 3);
        $relatedAgendas = $this->getRelatedAgendas(['Rapat Dengar Pendapat', 'Kunjungan Kerja'], 4);

        return view('v_kegiatan.pengawasan', compact(
            'stats',
            'instruments',
            'commissionOversight',
            'relatedNews',
            'relatedAgendas'
        ));
    }

    /**
     * Display Diplomasi Parlemen (F-11).
     */
    public function diplomasi()
    {
        $visitCount = $this->safeCount('agendas', fn () => Agenda::byType('Kunjungan Kerja')->count());
        $newsCount = $this->safeCount('news', fn () => News::published()->byCategory('Diplomasi Parlemen')->count());

        $stats = [
            ['icon' => 'fas fa-route', 'value' => (string) ($visitCount ?: 14), 'label' => 'Kunjungan Kerja & Studi Tiru', 'color' => 'var(--primary)'],
            ['icon' => 'fas fa-handshake', 'value' => '15', 'label' => 'Forum Kemitraan Daerah', 'color' => '#8A6D0B'],
            ['icon' => 'fas fa-building', 'value' => '9', 'label' => 'Penerimaan Delegasi Tamu', 'color' => '#1E6B43'],
            ['icon' => 'fas fa-newspaper', 'value' => (string) $newsCount, 'label' => 'Liputan Diplomasi', 'color' => '#6D28D9'],
        ];

        $programs = [
            [
                'icon' => 'fas fa-city',
                'judul' => 'Asosiasi & Kemitraan Antarkota (ADEKSI)',
                'warna' => 'var(--primary)',
                'deskripsi' => 'Kolaborasi aktif antar-DPRD kota se-Indonesia dalam merumuskan rekomendasi kebijakan otonomi daerah dan tata kelola perkotaan.',
            ],
            [
                'icon' => 'fas fa-globe-asia',
                'judul' => 'Kerja Sama Jabodetabekpunjur',
                'warna' => '#1E6B43',
                'deskripsi' => 'Sinergi lintas daerah untuk transportasi terintegrasi, pengendalian banjir lintas wilayah, dan pengelolaan lingkungan perkotaan.',
            ],
            [
                'icon' => 'fas fa-lightbulb',
                'judul' => 'Pertukaran Inovasi Smart City',
                'warna' => '#8A6D0B',
                'deskripsi' => 'Studi tiru dan pertukaran praktik baik digitalisasi parlemen, layanan perizinan terpadu, serta transparansi anggaran publik.',
            ],
            [
                'icon' => 'fas fa-university',
                'judul' => 'Penerimaan Delegasi & Forum Akademik',
                'warna' => '#6D28D9',
                'deskripsi' => 'Menerima kunjungan kerja DPRD daerah lain, perguruan tinggi, serta forum diskusi kebijakan publik bersama pemangku kepentingan.',
            ],
        ];

        $relatedNews = $this->getRelatedNews('Diplomasi Parlemen', 3);
        $relatedAgendas = $this->getRelatedAgendas(['Kunjungan Kerja', 'Rapat Kerja'], 4);

        return view('v_kegiatan.diplomasi', compact(
            'stats',
            'programs',
            'relatedNews',
            'relatedAgendas'
        ));
    }

    private function safeCount(string $table, callable $callback): int
    {
        try {
            if (!Schema::hasTable($table)) {
                return 0;
            }

            return (int) $callback();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    private function getRelatedNews(string $category, int $limit): Collection
    {
        try {
            if (!Schema::hasTable('news')) {
                return collect();
            }

            return News::published()
                ->byCategory($category)
                ->latest('published_at')
                ->take($limit)
                ->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    private function getRelatedAgendas(array $types, int $limit): Collection
    {
        try {
            if (!Schema::hasTable('agendas')) {
                return collect();
            }

            return Agenda::whereIn('type', $types)
                ->orderBy('start_time', 'desc')
                ->take($limit)
                ->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    private function getRelatedDocuments(array $types, int $limit): Collection
    {
        try {
            if (!Schema::hasTable('documents')) {
                return collect();
            }

            return Document::published()
                ->whereIn('type', $types)
                ->latest('published_at')
                ->take($limit)
                ->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }
}
