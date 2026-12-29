<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds for DPRD Kota Tangerang Selatan (2024–2029).
     * Ordered strictly: Ketua DPRD -> Wakil Ketua DPRD -> Anggota.
     * Leadership (Ketua & Wakil Ketua) have no commission.
     */
    public function run(): void
    {
        // Preserve any profile photos & custom dapil already uploaded/set by admin.
        $existingPhotos = [];
        $existingDapils = [];
        foreach (Member::all() as $existing) {
            $key = $this->normalizeNameKey($existing->name);
            if (!empty($existing->photo)) {
                $existingPhotos[$key] = $existing->photo;
            }
            if (!empty($existing->electoral_district) && !str_starts_with($existing->electoral_district, 'Dapil Tangsel')) {
                $existingDapils[$key] = $existing->electoral_district;
            }
        }

        Member::query()->delete();

        $members = [
            // =====================================================================
            // 1. KETUA DPRD (Non-Komisi)
            // =====================================================================
            [
                'name' => 'H. Abdul Rasyid, S.Ag., M.A.P',
                'party' => 'Partai Golongan Karya',
                'faction' => 'Fraksi Golkar',
                'position' => 'Ketua DPRD',
                'commission' => null,
                'electoral_district' => 'Dapil Serpong (SETU)',
                'biography' => 'Ketua DPRD Kota Tangerang Selatan periode 2024–2029 dari Fraksi Golkar. Anggota Badan Musyawarah dan Badan Anggaran DPRD Kota Tangerang Selatan.',
            ],

            // =====================================================================
            // 2. WAKIL KETUA DPRD (Non-Komisi)
            // =====================================================================
            [
                'name' => 'Dr. H. Mustopa, M.A.',
                'party' => 'Partai Keadilan Sejahtera',
                'faction' => 'Fraksi PKS',
                'position' => 'Wakil Ketua DPRD',
                'commission' => null,
                'biography' => 'Wakil Ketua DPRD Kota Tangerang Selatan periode 2024–2029 dan Wakil Ketua Fraksi PKS. Anggota Badan Musyawarah dan Badan Anggaran.',
            ],
            [
                'name' => 'Wanto Sugito, S.Sos.I., M.Sos',
                'party' => 'PDI Perjuangan',
                'faction' => 'Fraksi PDI-P',
                'position' => 'Wakil Ketua DPRD',
                'commission' => null,
                'biography' => 'Wakil Ketua DPRD Kota Tangerang Selatan periode 2024–2029 dari Fraksi PDI-P. Anggota Badan Musyawarah dan Badan Anggaran.',
            ],
            [
                'name' => 'Maria Teresa Suhardja, B.Sc',
                'party' => 'Partai Gerindra',
                'faction' => 'Fraksi Gerindra',
                'position' => 'Wakil Ketua DPRD',
                'commission' => null,
                'biography' => 'Wakil Ketua DPRD Kota Tangerang Selatan periode 2024–2029 dari Fraksi Gerindra. Anggota Badan Musyawarah dan Badan Anggaran.',
            ],

            // =====================================================================
            // 3. ANGGOTA DPRD — KOMISI I (Bidang Pemerintahan dan Hukum)
            // =====================================================================
            [
                'name' => 'Ledy M. P. Butar Butar, S.E',
                'party' => 'PDI Perjuangan',
                'faction' => 'Fraksi PDI-P',
                'position' => 'Anggota',
                'commission' => 'Komisi I',
                'biography' => 'Ketua Komisi I (Bidang Pemerintahan dan Hukum) DPRD Kota Tangerang Selatan. Anggota Badan Musyawarah, Badan Anggaran, dan Bapemperda.',
            ],
            [
                'name' => 'Ahmad Syawqi, S.Ds',
                'party' => 'Partai Gerindra',
                'faction' => 'Fraksi Gerindra',
                'position' => 'Anggota',
                'commission' => 'Komisi I',
                'biography' => 'Wakil Ketua Komisi I (Bidang Pemerintahan dan Hukum) DPRD Kota Tangerang Selatan. Anggota Badan Musyawarah dan Bapemperda.',
            ],
            [
                'name' => 'H. M. Yusuf, Lc',
                'party' => 'Partai Keadilan Sejahtera',
                'faction' => 'Fraksi PKS',
                'position' => 'Anggota',
                'commission' => 'Komisi I',
                'biography' => 'Sekretaris Komisi I (Bidang Pemerintahan dan Hukum) DPRD Kota Tangerang Selatan dan Anggota Badan Anggaran.',
            ],
            [
                'name' => 'Aguslan Busro, S.E',
                'party' => 'Partai Golongan Karya',
                'faction' => 'Fraksi Golkar',
                'position' => 'Anggota',
                'commission' => 'Komisi I',
                'biography' => 'Anggota Komisi I (Bidang Pemerintahan dan Hukum) dan Anggota Badan Musyawarah DPRD Kota Tangerang Selatan dari Fraksi Golkar.',
            ],
            [
                'name' => 'H. Muhamad Aziz, S.Ag., M.A',
                'party' => 'Partai Golongan Karya',
                'faction' => 'Fraksi Golkar',
                'position' => 'Anggota',
                'commission' => 'Komisi I',
                'biography' => 'Anggota Komisi I (Bidang Pemerintahan dan Hukum), Badan Anggaran, dan Badan Kehormatan DPRD Kota Tangerang Selatan dari Fraksi Golkar.',
            ],
            [
                'name' => 'Nabil Ahmad Fauzi, M.Soc.Sc',
                'party' => 'Partai Keadilan Sejahtera',
                'faction' => 'Fraksi PKS',
                'position' => 'Anggota',
                'commission' => 'Komisi I',
                'biography' => 'Anggota Komisi I (Bidang Pemerintahan dan Hukum) dan Anggota Bapemperda DPRD Kota Tangerang Selatan dari Fraksi PKS.',
            ],
            [
                'name' => 'Emilio Reyhan, S.Sos',
                'party' => 'PDI Perjuangan',
                'faction' => 'Fraksi PDI-P',
                'position' => 'Anggota',
                'commission' => 'Komisi I',
                'biography' => 'Anggota Komisi I (Bidang Pemerintahan dan Hukum) DPRD Kota Tangerang Selatan dari Fraksi PDI-P.',
            ],
            [
                'name' => 'Syauqi Farhan Mawali, S.Ikom',
                'party' => 'Partai Gerindra',
                'faction' => 'Fraksi Gerindra',
                'position' => 'Anggota',
                'commission' => 'Komisi I',
                'biography' => 'Wakil Ketua Fraksi Gerindra, Anggota Komisi I (Bidang Pemerintahan dan Hukum), dan Anggota Badan Musyawarah DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'H. Mohamad Soleh',
                'party' => 'PKB',
                'faction' => 'Fraksi PKB',
                'position' => 'Anggota',
                'commission' => 'Komisi I',
                'biography' => 'Wakil Ketua Fraksi PKB, Anggota Komisi I (Bidang Pemerintahan dan Hukum), dan Anggota Badan Musyawarah DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'Drs. Alexander Prabu, M.Pd., M.H',
                'party' => 'PSI',
                'faction' => 'Fraksi PSI',
                'position' => 'Anggota',
                'commission' => 'Komisi I',
                'biography' => 'Ketua Fraksi PSI, Anggota Komisi I (Bidang Pemerintahan dan Hukum), dan Anggota Badan Anggaran DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'Ir. H. Mohammad Rizki Jonis, M.Si',
                'party' => 'Partai Demokrat',
                'faction' => 'Fraksi Demokrat',
                'position' => 'Anggota',
                'commission' => 'Komisi I',
                'biography' => 'Ketua Fraksi Demokrat, Anggota Komisi I (Bidang Pemerintahan dan Hukum), Badan Musyawarah, dan Badan Anggaran DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'Yayang Bahtiar, S.E',
                'party' => 'PAN',
                'faction' => 'Fraksi PPN',
                'position' => 'Anggota',
                'commission' => 'Komisi I',
                'biography' => 'Ketua Fraksi PPN, Anggota Komisi I (Bidang Pemerintahan dan Hukum), Badan Musyawarah, dan Badan Anggaran DPRD Kota Tangerang Selatan.',
            ],

            // =====================================================================
            // 4. ANGGOTA DPRD — KOMISI II (Bidang Kesejahteraan Rakyat)
            // =====================================================================
            [
                'name' => 'H. Ricky Yuanda Bastian, S.Pd., M.M.',
                'party' => 'Partai Keadilan Sejahtera',
                'faction' => 'Fraksi PKS',
                'position' => 'Anggota',
                'commission' => 'Komisi II',
                'biography' => 'Ketua Komisi II (Bidang Kesejahteraan Rakyat) DPRD Kota Tangerang Selatan. Anggota Badan Musyawarah dan Bapemperda.',
            ],
            [
                'name' => 'H. Moch Ramlie MA, S.E., M.M',
                'party' => 'Partai Golongan Karya',
                'faction' => 'Fraksi Golkar',
                'position' => 'Anggota',
                'commission' => 'Komisi II',
                'biography' => 'Ketua Fraksi Golkar dan Wakil Ketua Komisi II (Bidang Kesejahteraan Rakyat). Anggota Badan Musyawarah dan Badan Anggaran.',
            ],
            [
                'name' => 'Adi Surya Purba, S.Sos., M.I.P',
                'party' => 'PDI Perjuangan',
                'faction' => 'Fraksi PDI-P',
                'position' => 'Anggota',
                'commission' => 'Komisi II',
                'biography' => 'Ketua Fraksi PDI-P dan Sekretaris Komisi II (Bidang Kesejahteraan Rakyat). Anggota Badan Musyawarah, Badan Anggaran, dan Bapemperda.',
            ],
            [
                'name' => 'Herna Dwi Kusumawati, S.H',
                'party' => 'Partai Golongan Karya',
                'faction' => 'Fraksi Golkar',
                'position' => 'Anggota',
                'commission' => 'Komisi II',
                'biography' => 'Sekretaris Fraksi Golkar, Anggota Komisi II (Bidang Kesejahteraan Rakyat), dan Anggota Badan Musyawarah DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'H. Badrusalam, S.Sos.I',
                'party' => 'Partai Golongan Karya',
                'faction' => 'Fraksi Golkar',
                'position' => 'Anggota',
                'commission' => 'Komisi II',
                'biography' => 'Anggota Komisi II (Bidang Kesejahteraan Rakyat), Badan Musyawarah, dan Bapemperda DPRD Kota Tangerang Selatan dari Fraksi Golkar.',
            ],
            [
                'name' => 'Dadang Darmawan, BE',
                'party' => 'Partai Keadilan Sejahtera',
                'faction' => 'Fraksi PKS',
                'position' => 'Anggota',
                'commission' => 'Komisi II',
                'biography' => 'Ketua Fraksi PKS, Anggota Komisi II (Bidang Kesejahteraan Rakyat), dan Anggota Badan Anggaran DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'Hj. Zulfa Sungki Setiawati, S.E',
                'party' => 'Partai Gerindra',
                'faction' => 'Fraksi Gerindra',
                'position' => 'Anggota',
                'commission' => 'Komisi II',
                'biography' => 'Ketua Fraksi Gerindra, Anggota Komisi II (Bidang Kesejahteraan Rakyat), Badan Musyawarah, dan Badan Anggaran DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'Ahmad Andi Wibowo, S.Sos',
                'party' => 'PKB',
                'faction' => 'Fraksi PKB',
                'position' => 'Anggota',
                'commission' => 'Komisi II',
                'biography' => 'Anggota Komisi II (Bidang Kesejahteraan Rakyat) DPRD Kota Tangerang Selatan dari Fraksi PKB.',
            ],
            [
                'name' => 'Steven Jansen S. B, S.Pd',
                'party' => 'PSI',
                'faction' => 'Fraksi PSI',
                'position' => 'Anggota',
                'commission' => 'Komisi II',
                'biography' => 'Sekretaris Fraksi PSI, Anggota Komisi II (Bidang Kesejahteraan Rakyat), Badan Musyawarah, dan Badan Anggaran DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'H. Yanto, S.M',
                'party' => 'Partai Demokrat',
                'faction' => 'Fraksi Demokrat',
                'position' => 'Anggota',
                'commission' => 'Komisi II',
                'biography' => 'Wakil Ketua Fraksi Demokrat, Anggota Komisi II (Bidang Kesejahteraan Rakyat), dan Anggota Badan Musyawarah DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'An Daryono Wiyono',
                'party' => 'NasDem',
                'faction' => 'Fraksi PPN',
                'position' => 'Anggota',
                'commission' => 'Komisi II',
                'biography' => 'Sekretaris Fraksi PPN dan Anggota Komisi II (Bidang Kesejahteraan Rakyat) DPRD Kota Tangerang Selatan.',
            ],

            // =====================================================================
            // 5. ANGGOTA DPRD — KOMISI III (Bidang Perekonomian dan Keuangan)
            // =====================================================================
            [
                'name' => 'Mulyanah Anwar',
                'party' => 'Partai Gerindra',
                'faction' => 'Fraksi Gerindra',
                'position' => 'Anggota',
                'commission' => 'Komisi III',
                'biography' => 'Ketua Komisi III (Bidang Perekonomian dan Keuangan) dan Sekretaris Fraksi Gerindra. Anggota Badan Anggaran dan Bapemperda.',
            ],
            [
                'name' => 'Dra. Made Laksmi Pusparini',
                'party' => 'PDI Perjuangan',
                'faction' => 'Fraksi PDI-P',
                'position' => 'Anggota',
                'commission' => 'Komisi III',
                'biography' => 'Wakil Ketua Komisi III (Bidang Perekonomian dan Keuangan), Wakil Ketua Fraksi PDI-P, dan Anggota Badan Kehormatan DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'Linda Eviyanti, S.H., M.Kn',
                'party' => 'Partai Golongan Karya',
                'faction' => 'Fraksi Golkar',
                'position' => 'Anggota',
                'commission' => 'Komisi III',
                'biography' => 'Sekretaris Komisi III (Bidang Perekonomian dan Keuangan) dan Anggota Bapemperda DPRD Kota Tangerang Selatan dari Fraksi Golkar.',
            ],
            [
                'name' => 'Piter Abdul Karim, S.M',
                'party' => 'Partai Golongan Karya',
                'faction' => 'Fraksi Golkar',
                'position' => 'Anggota',
                'commission' => 'Komisi III',
                'biography' => 'Anggota Komisi III (Bidang Perekonomian dan Keuangan) dan Anggota Badan Musyawarah DPRD Kota Tangerang Selatan dari Fraksi Golkar.',
            ],
            [
                'name' => 'Hendra Alamsyah, S.M.',
                'party' => 'Partai Keadilan Sejahtera',
                'faction' => 'Fraksi PKS',
                'position' => 'Anggota',
                'commission' => 'Komisi III',
                'biography' => 'Anggota Komisi III (Bidang Perekonomian dan Keuangan) dan Anggota Badan Kehormatan DPRD Kota Tangerang Selatan dari Fraksi PKS.',
            ],
            [
                'name' => 'H. Ali Rahmat, Lc. MIS',
                'party' => 'Partai Keadilan Sejahtera',
                'faction' => 'Fraksi PKS',
                'position' => 'Anggota',
                'commission' => 'Komisi III',
                'biography' => 'Anggota Komisi III (Bidang Perekonomian dan Keuangan) dan Anggota Badan Musyawarah DPRD Kota Tangerang Selatan dari Fraksi PKS.',
            ],
            [
                'name' => 'Hj. Rochani Amin, S.Pd.I',
                'party' => 'PKB',
                'faction' => 'Fraksi PKB',
                'position' => 'Anggota',
                'commission' => 'Komisi III',
                'biography' => 'Anggota Komisi III (Bidang Perekonomian dan Keuangan) dan Anggota Badan Musyawarah DPRD Kota Tangerang Selatan dari Fraksi PKB.',
            ],
            [
                'name' => 'Dr. Ferdiansyah, S.E., M.M',
                'party' => 'PSI',
                'faction' => 'Fraksi PSI',
                'position' => 'Anggota',
                'commission' => 'Komisi III',
                'biography' => 'Wakil Ketua Fraksi PSI, Anggota Komisi III (Bidang Perekonomian dan Keuangan), dan Anggota Bapemperda DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'Dr. Hj. Karlena, S.E., M.M',
                'party' => 'Partai Demokrat',
                'faction' => 'Fraksi Demokrat',
                'position' => 'Anggota',
                'commission' => 'Komisi III',
                'biography' => 'Sekretaris Fraksi Demokrat, Anggota Komisi III (Bidang Perekonomian dan Keuangan), dan Anggota Bapemperda DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'Hasbi Ikhsan Ramadhan, S.A.B',
                'party' => 'PAN',
                'faction' => 'Fraksi PPN',
                'position' => 'Anggota',
                'commission' => 'Komisi III',
                'biography' => 'Anggota Komisi III (Bidang Perekonomian dan Keuangan) DPRD Kota Tangerang Selatan dari Fraksi PPN.',
            ],

            // =====================================================================
            // 6. ANGGOTA DPRD — KOMISI IV (Bidang Pembangunan)
            // =====================================================================
            [
                'name' => 'Rachmat Hidayat, S.H',
                'party' => 'Partai Golongan Karya',
                'faction' => 'Fraksi Golkar',
                'position' => 'Anggota',
                'commission' => 'Komisi IV',
                'biography' => 'Ketua Komisi IV (Bidang Pembangunan) dan Wakil Ketua Fraksi Golkar. Anggota Badan Anggaran dan Bapemperda.',
            ],
            [
                'name' => 'Dr. Hj. Paramitha Messayu, S.Si., M.Sc',
                'party' => 'Partai Keadilan Sejahtera',
                'faction' => 'Fraksi PKS',
                'position' => 'Anggota',
                'commission' => 'Komisi IV',
                'biography' => 'Wakil Ketua Komisi IV (Bidang Pembangunan) dan Sekretaris Fraksi PKS. Anggota Badan Anggaran DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'H. Edy Mamat',
                'party' => 'Partai Gerindra',
                'faction' => 'Fraksi Gerindra',
                'position' => 'Anggota',
                'commission' => 'Komisi IV',
                'biography' => 'Sekretaris Komisi IV (Bidang Pembangunan) dan Anggota Badan Kehormatan DPRD Kota Tangerang Selatan dari Fraksi Gerindra.',
            ],
            [
                'name' => 'H. Deden Juardi, S.Sos., M.Si',
                'party' => 'Partai Golongan Karya',
                'faction' => 'Fraksi Golkar',
                'position' => 'Anggota',
                'commission' => 'Komisi IV',
                'biography' => 'Anggota Komisi IV (Bidang Pembangunan) dan Anggota Badan Anggaran DPRD Kota Tangerang Selatan dari Fraksi Golkar.',
            ],
            [
                'name' => 'H. M. Salman Faris, S.E',
                'party' => 'Partai Golongan Karya',
                'faction' => 'Fraksi Golkar',
                'position' => 'Anggota',
                'commission' => 'Komisi IV',
                'biography' => 'Anggota Komisi IV (Bidang Pembangunan) dan Anggota Badan Anggaran DPRD Kota Tangerang Selatan dari Fraksi Golkar.',
            ],
            [
                'name' => 'Nusaibah Jazuli, B.B.A., MBA',
                'party' => 'Partai Keadilan Sejahtera',
                'faction' => 'Fraksi PKS',
                'position' => 'Anggota',
                'commission' => 'Komisi IV',
                'biography' => 'Anggota Komisi IV (Bidang Pembangunan), Badan Musyawarah, dan Badan Anggaran DPRD Kota Tangerang Selatan dari Fraksi PKS.',
            ],
            [
                'name' => 'Syamsul Hariyanto',
                'party' => 'PDI Perjuangan',
                'faction' => 'Fraksi PDI-P',
                'position' => 'Anggota',
                'commission' => 'Komisi IV',
                'biography' => 'Sekretaris Fraksi PDI-P, Anggota Komisi IV (Bidang Pembangunan), dan Anggota Badan Anggaran DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'Amar, S.E',
                'party' => 'PDI Perjuangan',
                'faction' => 'Fraksi PDI-P',
                'position' => 'Anggota',
                'commission' => 'Komisi IV',
                'biography' => 'Anggota Komisi IV (Bidang Pembangunan) dan Anggota Badan Musyawarah DPRD Kota Tangerang Selatan dari Fraksi PDI-P.',
            ],
            [
                'name' => 'Muthmainnah',
                'party' => 'PKB',
                'faction' => 'Fraksi PKB',
                'position' => 'Anggota',
                'commission' => 'Komisi IV',
                'biography' => 'Ketua Fraksi PKB, Anggota Komisi IV (Bidang Pembangunan), dan Anggota Badan Anggaran DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'Sudiar, S.T., M.M',
                'party' => 'PKB',
                'faction' => 'Fraksi PKB',
                'position' => 'Anggota',
                'commission' => 'Komisi IV',
                'biography' => 'Sekretaris Fraksi PKB, Anggota Komisi IV (Bidang Pembangunan), Badan Anggaran, dan Bapemperda DPRD Kota Tangerang Selatan.',
            ],
            [
                'name' => 'Yulianah, S.E., M.M',
                'party' => 'PSI',
                'faction' => 'Fraksi PSI',
                'position' => 'Anggota',
                'commission' => 'Komisi IV',
                'biography' => 'Anggota Komisi IV (Bidang Pembangunan) dan Anggota Badan Musyawarah DPRD Kota Tangerang Selatan dari Fraksi PSI.',
            ],
            [
                'name' => 'Julham Firdaus',
                'party' => 'Partai Demokrat',
                'faction' => 'Fraksi Demokrat',
                'position' => 'Anggota',
                'commission' => 'Komisi IV',
                'biography' => 'Anggota Komisi IV (Bidang Pembangunan), Badan Anggaran, dan Badan Kehormatan DPRD Kota Tangerang Selatan dari Fraksi Demokrat.',
            ],
            [
                'name' => 'H. Abdul Mutholib',
                'party' => 'PPP',
                'faction' => 'Fraksi PPN',
                'position' => 'Anggota',
                'commission' => 'Komisi IV',
                'biography' => 'Wakil Ketua Fraksi PPN, Anggota Komisi IV (Bidang Pembangunan), dan Anggota Bapemperda DPRD Kota Tangerang Selatan.',
            ],
        ];

        foreach ($members as $data) {
            $key = $this->normalizeNameKey($data['name']);
            $isLeader = Member::isLeadershipPosition($data['position']);

            Member::create([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'photo' => $existingPhotos[$key] ?? null,
                'party' => $data['party'],
                'electoral_district' => $data['electoral_district'] ?? ($existingDapils[$key] ?? 'Kota Tangerang Selatan'),
                'province' => 'Banten',
                'position' => $data['position'],
                'commission' => $isLeader ? null : $data['commission'],
                'faction' => $data['faction'],
                'biography' => $data['biography'],
                'start_period' => '2024-08-29',
                'end_period' => '2029-08-29',
                'is_active' => true,
            ]);
        }
    }

    private function normalizeNameKey(string $name): string
    {
        return preg_replace('/[^a-z0-9]/', '', strtolower($name)) ?? strtolower($name);
    }
}
