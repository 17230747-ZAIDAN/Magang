<?php

namespace Tests\Feature;

use App\Models\Member;
use Tests\TestCase;

class AnggotaTest extends TestCase
{
    public function test_anggota_list_orders_ketua_then_wakil_ketua_then_anggota(): void
    {
        $ordered = Member::active()->orderedByHierarchy()->get();

        $this->assertCount(50, $ordered);
        $this->assertSame('Ketua DPRD', $ordered->first()->position);
        $this->assertSame('H. Abdul Rasyid, S.Ag., M.A.P', $ordered->first()->name);
        $this->assertNull($ordered->first()->commission);

        $wakil = $ordered->slice(1, 3)->values();
        $this->assertCount(3, $wakil);
        foreach ($wakil as $leader) {
            $this->assertStringStartsWith('Wakil Ketua', (string) $leader->position);
            $this->assertNull($leader->commission);
        }

        $regular = $ordered->slice(4);
        $this->assertCount(46, $regular);
        foreach ($regular as $member) {
            $this->assertSame('Anggota', $member->position);
            $this->assertContains($member->commission, ['Komisi I', 'Komisi II', 'Komisi III', 'Komisi IV']);
        }
    }

    public function test_anggota_index_displays_ketua_before_wakil_and_anggota(): void
    {
        $response = $this->get(route('anggota.index', ['per_page' => 24]));

        $response->assertStatus(200);
        $response->assertSee('Anggota DPRD Kota Tangerang Selatan');
        $response->assertSeeInOrder([
            'H. Abdul Rasyid, S.Ag., M.A.P',
            'Dr. H. Mustopa, M.A.',
            'Wanto Sugito, S.Sos.I., M.Sos',
            'Maria Teresa Suhardja, B.Sc',
        ]);
        $response->assertSee('pagination-nav');
        $response->assertSee('Berikutnya');
        $response->assertDontSee('w-5 h-5');
    }

    public function test_leadership_position_helper_identifies_ketua_and_wakil(): void
    {
        $this->assertTrue(Member::isLeadershipPosition('Ketua'));
        $this->assertTrue(Member::isLeadershipPosition('Ketua DPRD'));
        $this->assertTrue(Member::isLeadershipPosition('Wakil Ketua'));
        $this->assertTrue(Member::isLeadershipPosition('Wakil Ketua DPRD'));
        $this->assertFalse(Member::isLeadershipPosition('Anggota'));
        $this->assertFalse(Member::isLeadershipPosition(null));
    }
}
