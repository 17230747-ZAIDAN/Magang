<?php

namespace Tests\Feature;

use Tests\TestCase;

class KegiatanTest extends TestCase
{
    public function test_kegiatan_root_redirects_to_agenda(): void
    {
        $response = $this->get('/kegiatan');

        $response->assertRedirect(route('kegiatan.agenda'));
    }

    public function test_kegiatan_agenda_page_renders_and_supports_filters(): void
    {
        $response = $this->get(route('kegiatan.agenda'));

        $response->assertStatus(200);
        $response->assertSee('Agenda Kegiatan &amp; Sidang', false);
        $response->assertSee('Semua Agenda');
        $response->assertSee('Total Agenda Tercatat');
        $response->assertSee('Kegiatan &amp; Tugas Fungsi DPRD', false);

        $filtered = $this->get(route('kegiatan.agenda', [
            'type' => 'Sidang Paripurna',
            'status' => 'scheduled',
        ]));

        $filtered->assertStatus(200);
        $filtered->assertSee('Agenda Kegiatan &amp; Sidang', false);
    }

    public function test_kegiatan_legislasi_page_renders_monitoring_and_simasleg(): void
    {
        $response = $this->get(route('kegiatan.legislasi'));

        $response->assertStatus(200);
        $response->assertSee('Fungsi Legislasi &amp; Pemantauan Raperda', false);
        $response->assertSee('Pemantauan Status Raperda (Prolegda)');
        $response->assertSee('Alur Pembentukan Peraturan Daerah');
        $response->assertSee('Simasleg');

        $filtered = $this->get(route('kegiatan.legislasi', ['tahap' => 'Harmonisasi']));
        $filtered->assertStatus(200);
        $filtered->assertSee('Raperda Pengelolaan Sampah Berbasis Ekonomi Sirkular');
    }

    public function test_kegiatan_anggaran_page_renders_budget_sections(): void
    {
        $response = $this->get(route('kegiatan.anggaran'));

        $response->assertStatus(200);
        $response->assertSee('Fungsi Anggaran (APBD &amp; RAPBD)', false);
        $response->assertSee('Prioritas Sektor Belanja Daerah');
        $response->assertSee('Tahapan Pembahasan APBD');
    }

    public function test_kegiatan_pengawasan_page_renders_oversight_sections(): void
    {
        $response = $this->get(route('kegiatan.pengawasan'));

        $response->assertStatus(200);
        $response->assertSee('Fungsi Pengawasan Daerah');
        $response->assertSee('Mekanisme &amp; Instrumen Pengawasan', false);
        $response->assertSee('Fokus Pengawasan Komisi I–IV');
    }

    public function test_kegiatan_diplomasi_page_renders_diplomacy_sections(): void
    {
        $response = $this->get(route('kegiatan.diplomasi'));

        $response->assertStatus(200);
        $response->assertSee('Diplomasi &amp; Kemitraan Parlemen', false);
        $response->assertSee('Fokus Kerja Sama &amp; Kemitraan', false);
    }
}
