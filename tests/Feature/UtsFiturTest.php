<?php

namespace Tests\Feature;

use App\Services\SawService;
use Tests\TestCase;

class UtsFiturTest extends TestCase
{
    private function dataAlternatif(int $kuotaA): array
    {
        return [
            ['nama' => 'A', 'kuota' => $kuotaA, 'harga' => 50000, 'masa_aktif' => 30],
            ['nama' => 'B', 'kuota' => 30, 'harga' => 80000, 'masa_aktif' => 30],
        ];
    }

    public function test_halaman_utama_memuat_form_bandingkan_dan_riwayat_kosong(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="form-bandingkan"', false);
        $response->assertSee('Bandingkan Paket Pilihan Sendiri');
        $response->assertSee('Belum ada riwayat pencarian.');
    }

    public function test_query_contoh_saw_mengisi_form(): void
    {
        $response = $this->get('/?contoh=saw');

        $response->assertOk();
        $response->assertSee('value="15"', false);
        $response->assertSee('value="44000"', false);
    }

    public function test_post_bandingkan_dengan_data_contoh(): void
    {
        $response = $this->post('/bandingkan', ['alt' => SawService::CONTOH]);

        $response->assertOk();
        $response->assertSee('Rekomendasi: A');
        $response->assertSee('data-peringkat="1"', false);
        $response->assertSee('0,7900');
        $response->assertSee('0,7750');
        $response->assertSee('0,7000');
    }

    public function test_post_bandingkan_kuota_a_nol_ditolak(): void
    {
        $response = $this->post('/bandingkan', ['alt' => $this->dataAlternatif(0)]);

        $response->assertOk();
        $response->assertSee('Kuota A minimal 1 GB.');
    }

    public function test_post_bandingkan_kuota_a_101_ditolak(): void
    {
        $response = $this->post('/bandingkan', ['alt' => $this->dataAlternatif(101)]);

        $response->assertOk();
        $response->assertSee('Kuota A maksimal 100 GB.');
    }

    public function test_post_bandingkan_satu_baris_terisi_ditolak(): void
    {
        $response = $this->post('/bandingkan', [
            'alt' => [
                ['nama' => 'A', 'kuota' => 15, 'harga' => 50000, 'masa_aktif' => 30],
            ],
        ]);

        $response->assertOk();
        $response->assertSee('Isi minimal 2 alternatif.');
    }

    public function test_post_bandingkan_kuota_bukan_angka_menghasilkan_galat_validasi(): void
    {
        $response = $this->from('/')->post('/bandingkan', [
            'alt' => [
                ['nama' => 'A', 'kuota' => 'abc', 'harga' => 50000, 'masa_aktif' => 30],
                ['nama' => 'B', 'kuota' => 30, 'harga' => 80000, 'masa_aktif' => 30],
            ],
        ]);

        $response->assertSessionHasErrors('alt.0.kuota');
    }

    public function test_pencarian_valid_masuk_riwayat(): void
    {
        $this->post('/pilih', ['gb' => 12]);

        $riwayat = session('riwayat_pencarian', []);
        $this->assertCount(1, $riwayat);
        $this->assertSame(12, $riwayat[0]['kebutuhan_gb']);

        $response = $this->withSession(['riwayat_pencarian' => $riwayat])->get('/');

        $response->assertOk();
        $response->assertSee('data-kebutuhan="12"', false);
    }

    public function test_pencarian_ditolak_tidak_masuk_riwayat(): void
    {
        foreach ([0, 61] as $gb) {
            $this->post('/pilih', ['gb' => $gb]);

            $this->assertSame([], session('riwayat_pencarian', []));

            $response = $this->withSession(['riwayat_pencarian' => []])->get('/');
            $response->assertOk();
            $response->assertSee('Belum ada riwayat pencarian.');
        }
    }

    public function test_riwayat_maksimal_lima_dan_terbaru_di_atas(): void
    {
        foreach ([1, 6, 16, 31, 3, 12] as $gb) {
            $this->withSession(['riwayat_pencarian' => session('riwayat_pencarian', [])])
                ->post('/pilih', ['gb' => $gb]);
        }

        $riwayat = session('riwayat_pencarian', []);
        $this->assertCount(5, $riwayat);

        $response = $this->withSession(['riwayat_pencarian' => $riwayat])->get('/');

        $response->assertOk();
        $response->assertDontSee('data-kebutuhan="1"', false);
        $response->assertSee('data-kebutuhan="12"', false);
    }

    public function test_hapus_riwayat_mengosongkan_riwayat(): void
    {
        $awal = [
            ['kebutuhan_gb' => 12, 'paket_gb' => 15, 'harga' => 50000, 'sisa_gb' => 3],
        ];

        $response = $this->withSession(['riwayat_pencarian' => $awal])
            ->post('/riwayat/hapus');

        $response->assertRedirect('/');
        $response->assertSessionMissing('riwayat_pencarian');

        $halaman = $this->withSession(['riwayat_pencarian' => session('riwayat_pencarian', [])])
            ->get('/');

        $halaman->assertOk();
        $halaman->assertSee('Belum ada riwayat pencarian.');
    }
}
