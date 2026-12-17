<?php

namespace Tests\Feature;

use Tests\TestCase;

class PaketPasTest extends TestCase
{
    public function test_halaman_utama_terbuka_tanpa_login(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('PaketPas');
        $response->assertSee('Pilih Paket');
    }

    public function test_query_gb_mengisi_kolom_input(): void
    {
        $response = $this->get('/?gb=12');

        $response->assertStatus(200);
        $response->assertSee('value="12"', false);
    }

    public function test_post_gb_12_menampilkan_paket_15_gb(): void
    {
        $response = $this->post('/pilih', ['gb' => 12]);

        $response->assertStatus(200);
        $response->assertSee('Paket 15 GB');
        $response->assertSee('Rp50.000');
        $response->assertSee('Sisa kuota 3 GB');
    }

    public function test_post_gb_0_ditolak_dengan_pesan_minimal(): void
    {
        $response = $this->post('/pilih', ['gb' => 0]);

        $response->assertStatus(200);
        $response->assertSee('Kebutuhan minimal 1 GB.');
    }

    public function test_post_gb_61_ditolak_dengan_pesan_maksimal(): void
    {
        $response = $this->post('/pilih', ['gb' => 61]);

        $response->assertStatus(200);
        $response->assertSee('Kebutuhan maksimal 60 GB.');
    }

    public function test_post_gb_bukan_angka_menghasilkan_galat_validasi(): void
    {
        $response = $this->from('/')->post('/pilih', ['gb' => 'abc']);

        $response->assertSessionHasErrors('gb');
    }

    public function test_post_gb_kosong_menghasilkan_galat_validasi(): void
    {
        $response = $this->from('/')->post('/pilih', ['gb' => '']);

        $response->assertSessionHasErrors('gb');
    }

    public function test_post_gb_desimal_menghasilkan_galat_validasi(): void
    {
        $response = $this->from('/')->post('/pilih', ['gb' => '5.5']);

        $response->assertSessionHasErrors('gb');
    }
}
