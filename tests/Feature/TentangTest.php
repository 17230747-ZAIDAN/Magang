<?php

namespace Tests\Feature;

use Tests\TestCase;

class TentangTest extends TestCase
{
    public function test_tentang_root_redirects_to_profil(): void
    {
        $response = $this->get('/tentang');

        $response->assertRedirect(route('tentang.profil'));
    }

    public function test_tentang_profil_page_renders_with_prd_sections_and_navigation(): void
    {
        $response = $this->get(route('tentang.profil'));

        $response->assertStatus(200);
        $response->assertSee('Profil DPRD Kota Tangerang Selatan');
        $response->assertSee('Visi');
        $response->assertSee('Misi');
        $response->assertSee('Fungsi dan Wewenang');
        $response->assertSee('Hak dan Kewajiban DPRD');
        $response->assertSee('Pimpinan DPRD Kota Tangerang Selatan');
        $response->assertSee('Informasi Anggota');
        $response->assertSee('Alat Kelengkapan');
        $response->assertSee('Sejarah');
        $response->assertSee('Sekretariat Jenderal');
    }

    public function test_tentang_alat_kelengkapan_page_renders_factions_commissions_and_bodies(): void
    {
        $response = $this->get(route('tentang.alat-kelengkapan'));

        $response->assertStatus(200);
        $response->assertSee('Alat Kelengkapan Dewan (AKD)');
        $response->assertSee('8 fraksi');
        $response->assertSee('Komisi I');
        $response->assertSee('Komisi IV');
        $response->assertSee('Badan Pembentukan Perda (Bapemperda / Baleg)');
        $response->assertSee('Badan Anggaran (Banggar)');
        $response->assertSee('Badan Kehormatan (BK)');
        $response->assertSee('Badan Musyawarah (Bamus)');
        $response->assertSee('Panitia Khusus (Pansus)');
    }

    public function test_tentang_sejarah_page_renders_consistent_facts_and_timeline(): void
    {
        $response = $this->get(route('tentang.sejarah'));

        $response->assertStatus(200);
        $response->assertSee('Sejarah DPRD Kota Tangerang Selatan');
        $response->assertSee('Kecamatan Diwakili');
        $response->assertSee('Periode (2009–2029)');
        $response->assertSee('Linimasa Perjalanan DPRD');
        $response->assertSee('Ketua DPRD dari Masa ke Masa');
        $response->assertSee('Dasar Hukum Pembentukan');
        $response->assertSee('UU No. 51 Tahun 2008');
    }

    public function test_tentang_sekretariat_page_renders_organization_and_service_hours(): void
    {
        $response = $this->get(route('tentang.sekretariat'));

        $response->assertStatus(200);
        $response->assertSee('Sekretariat DPRD');
        $response->assertSee('Pimpinan Sekretariat');
        $response->assertSee('Tugas Pokok dan Fungsi');
        $response->assertSee('Struktur Organisasi');
        $response->assertSee('Layanan Masyarakat (PPID)');
        $response->assertSee('Jam Layanan');
    }
}
