<?php

namespace Tests\Feature;

use Tests\TestCase;

class MediaTvTest extends TestCase
{
    public function test_beranda_contains_profil_dprd_2024_tv_parlemen_link(): void
    {
        $response = $this->get(route('beranda'));

        $response->assertStatus(200);
        $response->assertSee('TV Parlemen');
        $response->assertSee('PROFIL DPRD 2024');
        $response->assertSee('https://www.youtube.com/@dprdtangerangselatan/featured');
    }

    public function test_tv_parlemen_page_renders_with_profil_dprd_2024_link(): void
    {
        $response = $this->get(route('media.tv'));

        $response->assertStatus(200);
        $response->assertSee('TV Parlemen DPRD Kota Tangerang Selatan');
        $response->assertSee('PROFIL DPRD 2024');
        $response->assertSee('https://www.youtube.com/@dprdtangerangselatan/featured');
    }
}
