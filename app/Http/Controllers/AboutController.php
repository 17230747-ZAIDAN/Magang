<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Member;
use Illuminate\Support\Facades\Schema;

class AboutController extends Controller
{
    /**
     * Display the DPRD institutional profile page.
     */
    public function profil()
    {
        $portalCounts = $this->getPortalCounts();

        $institutionalStats = [
            ['icon' => 'fas fa-users', 'value' => '50', 'label' => 'Anggota DPRD', 'color' => 'var(--primary)'],
            ['icon' => 'fas fa-layer-group', 'value' => '8', 'label' => 'Fraksi Dewan', 'color' => 'var(--accent)'],
            ['icon' => 'fas fa-sitemap', 'value' => '4', 'label' => 'Komisi Bidang', 'color' => '#2c7a4b'],
            ['icon' => 'fas fa-map-marked-alt', 'value' => '7', 'label' => 'Kecamatan Diwakili', 'color' => '#7b3fa0'],
        ];

        $rights = [
            'Hak interpelasi (meminta keterangan kepada kepala daerah)',
            'Hak angket (melakukan penyelidikan kebijakan pemerintah daerah)',
            'Hak menyatakan pendapat atas kebijakan kepala daerah',
            'Hak mengajukan rancangan peraturan daerah',
            'Hak mengajukan pertanyaan kepada kepala daerah',
            'Hak imunitas dalam melaksanakan tugas',
        ];

        $obligations = [
            'Memegang teguh Pancasila dan UUD 1945',
            'Mentaati peraturan perundang-undangan',
            'Melaksanakan kehidupan demokrasi dan menghormati HAM',
            'Mempertahankan dan memelihara kerukunan nasional',
            'Mendahulukan kepentingan negara di atas kepentingan pribadi',
            'Menyerap dan menghimpun aspirasi masyarakat',
        ];

        $leaders = [
            ['jabatan' => 'Ketua DPRD', 'nama' => 'H. Abdul Rasyid, S.Ag., M.A.P', 'fraksi' => 'Golkar', 'icon' => 'fas fa-user-tie'],
            ['jabatan' => 'Wakil Ketua DPRD', 'nama' => 'Dr. H. Mustopa, M.A.', 'fraksi' => 'PKS', 'icon' => 'fas fa-user-tie'],
            ['jabatan' => 'Wakil Ketua DPRD', 'nama' => 'Wanto Sugito, S.Sos.I., M.Sos', 'fraksi' => 'PDI-P', 'icon' => 'fas fa-user-tie'],
            ['jabatan' => 'Wakil Ketua DPRD', 'nama' => 'Maria Teresa Suhardja, B.Sc', 'fraksi' => 'Gerindra', 'icon' => 'fas fa-user-tie'],
        ];

        return view('v_tentang.profil', compact(
            'portalCounts',
            'institutionalStats',
            'rights',
            'obligations',
            'leaders'
        ));
    }

    /**
     * Display the Alat Kelengkapan Dewan (AKD) page.
     */
    public function alatKelengkapan()
    {
        $factions = [
            ['nama' => 'Fraksi Golkar', 'partai' => 'Partai Golongan Karya', 'factionKey' => 'Fraksi Golkar', 'kursi' => 11, 'bg' => '#CA8A04', 'text' => '#854D0E', 'icon' => 'fas fa-users'],
            ['nama' => 'Fraksi PKS', 'partai' => 'Partai Keadilan Sejahtera', 'factionKey' => 'Fraksi PKS', 'kursi' => 9, 'bg' => '#C2410C', 'text' => '#9A3412', 'icon' => 'fas fa-users'],
            ['nama' => 'Fraksi PDI-P', 'partai' => 'PDI Perjuangan', 'factionKey' => 'Fraksi PDI-P', 'kursi' => 7, 'bg' => '#B91C1C', 'text' => '#991B1B', 'icon' => 'fas fa-users'],
            ['nama' => 'Fraksi Gerindra', 'partai' => 'Partai Gerakan Indonesia Raya', 'factionKey' => 'Fraksi Gerindra', 'kursi' => 6, 'bg' => '#B45309', 'text' => '#92400E', 'icon' => 'fas fa-users'],
            ['nama' => 'Fraksi PKB', 'partai' => 'Partai Kebangkitan Bangsa', 'factionKey' => 'Fraksi PKB', 'kursi' => 5, 'bg' => '#166534', 'text' => '#166534', 'icon' => 'fas fa-users'],
            ['nama' => 'Fraksi PSI', 'partai' => 'Partai Solidaritas Indonesia', 'factionKey' => 'Fraksi PSI', 'kursi' => 4, 'bg' => '#DC2626', 'text' => '#991B1B', 'icon' => 'fas fa-users'],
            ['nama' => 'Fraksi Demokrat', 'partai' => 'Partai Demokrat', 'factionKey' => 'Fraksi Demokrat', 'kursi' => 4, 'bg' => '#1E40AF', 'text' => '#1E40AF', 'icon' => 'fas fa-users'],
            ['nama' => 'Fraksi PPN', 'partai' => 'PAN, PPP & Partai NasDem', 'factionKey' => 'Fraksi PPN', 'kursi' => 4, 'bg' => '#0F766E', 'text' => '#115E59', 'icon' => 'fas fa-users'],
        ];

        $commissions = [
            [
                'nama' => 'Komisi I',
                'bidang' => 'Bidang Pemerintahan dan Hukum',
                'icon' => 'fas fa-landmark',
                'warna' => '#0B3C6F',
                'mitra' => 'Bagian Hukum, Dinas Kependudukan dan Pencatatan Sipil, Satpol PP, Bakesbangpol, Bagian Organisasi',
                'tugas' => ['Membahas Raperda bidang pemerintahan & hukum', 'Mengawasi penegakan peraturan daerah', 'Memantau pelayanan administrasi kependudukan'],
            ],
            [
                'nama' => 'Komisi II',
                'bidang' => 'Bidang Kesejahteraan Rakyat',
                'icon' => 'fas fa-heartbeat',
                'warna' => '#8A6D0B',
                'mitra' => 'Dinas Kesehatan, Dinas Pendidikan, Dinas Sosial, Dinas Ketenagakerjaan, Dinas Pemuda & Olahraga',
                'tugas' => ['Mengawasi program kesehatan dan pendidikan', 'Memantau perlindungan sosial warga', 'Membahas Perda bidang kesejahteraan rakyat'],
            ],
            [
                'nama' => 'Komisi III',
                'bidang' => 'Bidang Perekonomian dan Keuangan',
                'icon' => 'fas fa-chart-line',
                'warna' => '#1E6B43',
                'mitra' => 'BPKAD, Bapenda, Dinas Perindag, Dinas Koperasi & UKM, Dinas Ketahanan Pangan',
                'tugas' => ['Membahas dan menyetujui RAPBD', 'Mengawasi pengelolaan keuangan & pendapatan daerah', 'Mendorong iklim investasi dan UMKM daerah'],
            ],
            [
                'nama' => 'Komisi IV',
                'bidang' => 'Bidang Pembangunan',
                'icon' => 'fas fa-hard-hat',
                'warna' => '#6D28D9',
                'mitra' => 'Dinas PUPR, Dinas Perkimta, Dinas Lingkungan Hidup, Dinas Perhubungan, Diskominfo',
                'tugas' => ['Mengawasi proyek pembangunan infrastruktur', 'Membahas Perda penataan ruang', 'Memantau kualitas lingkungan hidup & transportasi'],
            ],
        ];

        $bodies = [
            [
                'icon' => 'fas fa-file-signature',
                'warna' => '#0B3C6F',
                'nama' => 'Badan Pembentukan Perda (Bapemperda / Baleg)',
                'desc' => 'Mempersiapkan, merumuskan, dan membahas rancangan peraturan daerah yang berasal dari inisiatif DPRD, serta melakukan harmonisasi produk legislasi daerah.',
            ],
            [
                'icon' => 'fas fa-calculator',
                'warna' => '#8A6D0B',
                'nama' => 'Badan Anggaran (Banggar)',
                'desc' => 'Membahas rancangan APBD dan perubahan APBD bersama tim anggaran pemerintah daerah, serta memberikan pendapat atas rancangan pertanggungjawaban APBD.',
            ],
            [
                'icon' => 'fas fa-balance-scale',
                'warna' => '#6D28D9',
                'nama' => 'Badan Kehormatan (BK)',
                'desc' => 'Memantau dan mengevaluasi disiplin serta kepatuhan anggota DPRD terhadap kode etik, tata tertib, dan sumpah/janji jabatan.',
            ],
            [
                'icon' => 'fas fa-handshake',
                'warna' => '#1E6B43',
                'nama' => 'Badan Musyawarah (Bamus)',
                'desc' => 'Menyusun agenda sidang dan rapat DPRD, serta mengkoordinasikan jadwal pelaksanaan tugas alat kelengkapan dewan.',
            ],
        ];

        return view('v_tentang.alat-kelengkapan', compact('factions', 'commissions', 'bodies'));
    }

    /**
     * Display the DPRD history page.
     */
    public function sejarah()
    {
        $highlights = [
            ['2008', 'Tahun Berdiri'],
            ['50', 'Anggota Saat Ini'],
            ['4', 'Periode (2009–2029)'],
            ['7', 'Kecamatan Diwakili'],
        ];

        $milestones = [
            [
                'tahun' => '2008',
                'judul' => 'Pembentukan Kota Tangerang Selatan',
                'deskripsi' => 'Kota Tangerang Selatan resmi terbentuk pada 26 November 2008 berdasarkan UU No. 51 Tahun 2008, mempersiapkan penyelenggaraan pemerintahan daerah dan lembaga legislatif pertama.',
                'sisi' => 'right',
            ],
            [
                'tahun' => '2009',
                'judul' => 'DPRD Periode I (2009–2014)',
                'deskripsi' => 'Periode pertama dengan 45 anggota hasil Pemilu 2009. Fokus utama adalah pembentukan regulasi dasar kota baru: RTRW, RPJMD, dan peraturan daerah pondasi pembangunan kota.',
                'sisi' => 'left',
            ],
            [
                'tahun' => '2014',
                'judul' => 'DPRD Periode II (2014–2019)',
                'deskripsi' => 'Jumlah anggota bertambah menjadi 50 orang sesuai pertumbuhan penduduk. Lahir berbagai Perda strategis di bidang pendidikan, kesehatan, dan tata ruang.',
                'sisi' => 'right',
            ],
            [
                'tahun' => '2019',
                'judul' => 'DPRD Periode III (2019–2024)',
                'deskripsi' => 'Periode ini diwarnai tantangan pandemi COVID-19 (2020–2022). DPRD berperan aktif dalam kebijakan pemulihan ekonomi dan refokusing anggaran daerah.',
                'sisi' => 'left',
            ],
            [
                'tahun' => '2024',
                'judul' => 'DPRD Periode IV (2024–2029)',
                'deskripsi' => 'Hasil Pemilu Legislatif 2024, DPRD kini diisi 50 anggota dari 10 partai politik dalam 8 fraksi. Fokus pada digitalisasi layanan publik dan penguatan ekonomi daerah.',
                'sisi' => 'right',
            ],
        ];

        $pastChairpersons = [
            ['masa' => '2009–2014', 'nama' => 'H. M. Norodom Sukarno, S.H.', 'fraksi' => 'Golkar', 'periode' => 'Periode I'],
            ['masa' => '2014–2019', 'nama' => 'Hj. Martina Budiani, S.E., M.M.', 'fraksi' => 'PDI Perjuangan', 'periode' => 'Periode II'],
            ['masa' => '2019–2024', 'nama' => 'Ir. Suparman Hadi, M.T.', 'fraksi' => 'PKS', 'periode' => 'Periode III'],
            ['masa' => '2024–2029', 'nama' => 'H. Abdul Rasyid, S.Ag., M.A.P', 'fraksi' => 'Golkar', 'periode' => 'Periode IV'],
        ];

        $legalBases = [
            ['UU No. 51 Tahun 2008', 'Pembentukan Kota Tangerang Selatan di Provinsi Banten'],
            ['UU No. 23 Tahun 2014', 'Pemerintahan Daerah'],
            ['UU No. 17 Tahun 2014', 'Majelis Permusyawaratan Rakyat, DPR, DPD, dan DPRD (UU MD3)'],
            ['Peraturan DPRD No. 1/2024', 'Tata Tertib DPRD Kota Tangerang Selatan Periode 2024–2029'],
        ];

        return view('v_tentang.sejarah', compact(
            'highlights',
            'milestones',
            'pastChairpersons',
            'legalBases'
        ));
    }

    /**
     * Display the Secretariat page.
     */
    public function sekretariat()
    {
        $secretary = [
            'jabatan' => 'Sekretaris DPRD',
            'nama' => 'H. ABDUL AZIZ AM, ST., MT',
            'icon' => 'fas fa-user-tie',
        ];

        $leaders = [
            [
                'jabatan' => $secretary['jabatan'],
                'nama' => $secretary['nama'],
                'icon' => $secretary['icon'],
            ],
            [
                'jabatan' => 'Kepala Bagian Umum dan Kepegawaian',
                'nama' => 'MUHAMAD IRLANDY NOPAN, S.STP',
                'icon' => 'fas fa-building',
            ],
            [
                'jabatan' => 'Kepala Bagian Program dan Keuangan',
                'nama' => 'Dra. SURATININGSIH, MM',
                'icon' => 'fas fa-coins',
            ],
            [
                'jabatan' => 'Kepala Bagian Persidangan dan Perundang-undangan',
                'nama' => 'H. APLAHUNNAJAT, S.Sos',
                'icon' => 'fas fa-gavel',
            ],
            [
                'jabatan' => 'Kepala Bagian Fasilitasi Penganggaran dan Pengawasan',
                'nama' => 'TONNY SOEWANDI, ST',
                'icon' => 'fas fa-chart-line',
            ],
        ];

        $duties = [
            [
                'icon' => 'fas fa-tasks',
                'warna' => 'var(--primary)',
                'judul' => 'Tugas Pokok',
                'items' => [
                    'Menyelenggarakan administrasi kesekretariatan DPRD',
                    'Menyelenggarakan administrasi keuangan DPRD',
                    'Mendukung pelaksanaan tugas dan fungsi DPRD',
                    'Menyediakan dan mengoordinasikan tenaga ahli DPRD',
                    'Melaksanakan kebijakan teknis sesuai arahan Ketua DPRD',
                ],
            ],
            [
                'icon' => 'fas fa-cogs',
                'warna' => '#1E6B43',
                'judul' => 'Fungsi Utama',
                'items' => [
                    'Penyusunan kebijakan teknis administrasi DPRD',
                    'Penyelenggaraan administrasi kesekretariatan',
                    'Penyelenggaraan administrasi keuangan',
                    'Fasilitasi penyelenggaraan rapat dan sidang',
                    'Penyiapan bahan rancangan peraturan perundang-undangan',
                ],
            ],
            [
                'icon' => 'fas fa-archive',
                'warna' => '#6D28D9',
                'judul' => 'Pengelolaan Dokumen',
                'items' => [
                    'Pengarsipan risalah rapat dan sidang DPRD',
                    'Pengelolaan perpustakaan dan dokumentasi dewan',
                    'Pemeliharaan arsip produk legislasi',
                    'Penyebaran informasi melalui media resmi',
                    'Pengelolaan website dan media sosial DPRD',
                ],
            ],
            [
                'icon' => 'fas fa-headset',
                'warna' => '#8A6D0B',
                'judul' => 'Layanan Masyarakat (PPID)',
                'items' => [
                    'Menerima dan mendistribusikan surat masuk dari masyarakat',
                    'Menyediakan layanan informasi publik (PPID)',
                    'Memfasilitasi kunjungan edukasi masyarakat ke DPRD',
                    'Mengoordinasikan aspirasi yang masuk ke masing-masing komisi',
                    'Mendokumentasikan dan mempublikasikan kegiatan dewan',
                ],
            ],
        ];

        $divisions = [
            [
                'jabatan' => 'Kepala Bagian Umum dan Kepegawaian',
                'nama' => 'MUHAMAD IRLANDY NOPAN, S.STP',
                'icon' => 'fas fa-building',
                'warna' => 'var(--primary)',
            ],
            [
                'jabatan' => 'Kepala Bagian Program dan Keuangan',
                'nama' => 'Dra. SURATININGSIH, MM',
                'icon' => 'fas fa-coins',
                'warna' => '#8A6D0B',
            ],
            [
                'jabatan' => 'Kepala Bagian Persidangan dan Perundang-undangan',
                'nama' => 'H. APLAHUNNAJAT, S.Sos',
                'icon' => 'fas fa-gavel',
                'warna' => '#1E6B43',
            ],
            [
                'jabatan' => 'Kepala Bagian Fasilitasi Penganggaran dan Pengawasan',
                'nama' => 'TONNY SOEWANDI, ST',
                'icon' => 'fas fa-chart-line',
                'warna' => '#6D28D9',
            ],
        ];

        $officeHours = [
            ['Senin – Kamis', '08.00 – 16.00 WIB'],
            ['Jumat', '08.00 – 16.30 WIB'],
            ['Sabtu – Minggu', 'Tutup'],
        ];

        return view('v_tentang.sekretariat', compact(
            'secretary',
            'leaders',
            'duties',
            'divisions',
            'officeHours'
        ));
    }

    /**
     * Safely retrieve live portal counts when database tables exist.
     */
    private function getPortalCounts(): array
    {
        try {
            $members = Schema::hasTable('members') ? Member::active()->count() : 0;
            $documents = Schema::hasTable('documents') ? Document::published()->count() : 0;

            return [
                'members' => $members,
                'documents' => $documents,
            ];
        } catch (\Throwable $e) {
            return [
                'members' => 0,
                'documents' => 0,
            ];
        }
    }
}
