<?php

namespace Tests\Unit;

use App\Services\SawService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SawServiceTest extends TestCase
{
    private static function barisKosong(): array
    {
        return ['nama' => '', 'kuota' => '', 'harga' => '', 'masa_aktif' => ''];
    }

    /**
     * Data uji: A memakai kuota yang diubah-ubah, B tetap, baris 3 sampai 5 kosong.
     */
    private static function dataKuotaA(int $kuotaA): array
    {
        return [
            ['nama' => 'A', 'kuota' => $kuotaA, 'harga' => 50000, 'masa_aktif' => 30],
            ['nama' => 'B', 'kuota' => 30, 'harga' => 80000, 'masa_aktif' => 30],
            self::barisKosong(),
            self::barisKosong(),
            self::barisKosong(),
        ];
    }

    public static function dataBatasKuota(): array
    {
        return [
            'kuota 0 di bawah batas bawah' => [0, false, 'Kuota A minimal 1 GB.'],
            'kuota 1 pada batas bawah' => [1, true, [['B', 1, 0.8125], ['A', 2, 0.71]]],
            'kuota 2 di atas batas bawah' => [2, true, [['B', 1, 0.8125], ['A', 2, 0.72]]],
            'kuota 99 di bawah batas atas' => [99, true, [['A', 1, 1.0], ['B', 2, 0.6034]]],
            'kuota 100 pada batas atas' => [100, true, [['A', 1, 1.0], ['B', 2, 0.6025]]],
            'kuota 101 di atas batas atas' => [101, false, 'Kuota A maksimal 100 GB.'],
        ];
    }

    #[DataProvider('dataBatasKuota')]
    public function test_batas_kuota_alternatif_a(int $kuotaA, bool $valid, array|string $harapan): void
    {
        $hasil = (new SawService())->bandingkan(self::dataKuotaA($kuotaA));

        $this->assertSame($valid, $hasil['valid']);

        if (! $valid) {
            $this->assertSame($harapan, $hasil['pesan']);
            $this->assertSame([], $hasil['hasil']);
            $this->assertNull($hasil['terbaik']);

            return;
        }

        $this->assertCount(2, $hasil['hasil']);

        foreach ($harapan as $i => $baris) {
            $this->assertSame($baris[0], $hasil['hasil'][$i]['nama']);
            $this->assertSame($baris[1], $hasil['hasil'][$i]['peringkat']);
            $this->assertEqualsWithDelta($baris[2], $hasil['hasil'][$i]['skor'], 0.00001);
        }

        $this->assertSame($harapan[0][0], $hasil['terbaik']);
    }

    public function test_data_contoh_valid_dan_terurut(): void
    {
        $hasil = (new SawService())->bandingkan(SawService::CONTOH);

        $this->assertTrue($hasil['valid']);
        $this->assertSame('Perbandingan selesai.', $hasil['pesan']);
        $this->assertSame('A', $hasil['terbaik']);
        $this->assertCount(3, $hasil['hasil']);

        $this->assertSame('A', $hasil['hasil'][0]['nama']);
        $this->assertSame('B', $hasil['hasil'][1]['nama']);
        $this->assertSame('C', $hasil['hasil'][2]['nama']);

        $this->assertEqualsWithDelta(0.79, $hasil['hasil'][0]['skor'], 0.00001);
        $this->assertEqualsWithDelta(0.775, $hasil['hasil'][1]['skor'], 0.00001);
        $this->assertEqualsWithDelta(0.7, $hasil['hasil'][2]['skor'], 0.00001);

        $this->assertSame(1, $hasil['hasil'][0]['peringkat']);
        $this->assertSame(2, $hasil['hasil'][1]['peringkat']);
        $this->assertSame(3, $hasil['hasil'][2]['peringkat']);
    }

    public function test_nilai_berupa_string_dari_form_tetap_diproses(): void
    {
        $baris = [
            ['nama' => 'A', 'kuota' => '15', 'harga' => '50000', 'masa_aktif' => '30'],
            ['nama' => 'B', 'kuota' => '30', 'harga' => '80000', 'masa_aktif' => '30'],
        ];

        $hasil = (new SawService())->bandingkan($baris);

        $this->assertTrue($hasil['valid']);
        $this->assertSame('A', $hasil['hasil'][0]['nama']);
        $this->assertEqualsWithDelta(0.85, $hasil['hasil'][0]['skor'], 0.00001);
        $this->assertSame('B', $hasil['hasil'][1]['nama']);
        $this->assertEqualsWithDelta(0.8125, $hasil['hasil'][1]['skor'], 0.00001);
    }

    public function test_kosong_atau_satu_baris_terisi_ditolak(): void
    {
        $saw = new SawService();

        $tanpaBaris = $saw->bandingkan([]);
        $this->assertFalse($tanpaBaris['valid']);
        $this->assertSame('Isi minimal 2 alternatif.', $tanpaBaris['pesan']);

        $semuaKosong = $saw->bandingkan([self::barisKosong(), self::barisKosong(), self::barisKosong()]);
        $this->assertFalse($semuaKosong['valid']);
        $this->assertSame('Isi minimal 2 alternatif.', $semuaKosong['pesan']);

        $satuBaris = $saw->bandingkan([
            ['nama' => 'A', 'kuota' => 15, 'harga' => 50000, 'masa_aktif' => 30],
            self::barisKosong(),
        ]);
        $this->assertFalse($satuBaris['valid']);
        $this->assertSame('Isi minimal 2 alternatif.', $satuBaris['pesan']);
    }

    public function test_enam_baris_terisi_ditolak(): void
    {
        $baris = [
            ['nama' => 'A', 'kuota' => 10, 'harga' => 50000, 'masa_aktif' => 30],
            ['nama' => 'B', 'kuota' => 20, 'harga' => 60000, 'masa_aktif' => 30],
            ['nama' => 'C', 'kuota' => 30, 'harga' => 70000, 'masa_aktif' => 30],
            ['nama' => 'D', 'kuota' => 40, 'harga' => 80000, 'masa_aktif' => 30],
            ['nama' => 'E', 'kuota' => 50, 'harga' => 90000, 'masa_aktif' => 30],
            ['nama' => 'F', 'kuota' => 60, 'harga' => 100000, 'masa_aktif' => 30],
        ];

        $hasil = (new SawService())->bandingkan($baris);

        $this->assertFalse($hasil['valid']);
        $this->assertSame('Maksimal 5 alternatif.', $hasil['pesan']);
    }

    public function test_lima_baris_terisi_valid(): void
    {
        $baris = [
            ['nama' => 'A', 'kuota' => 10, 'harga' => 50000, 'masa_aktif' => 30],
            ['nama' => 'B', 'kuota' => 20, 'harga' => 60000, 'masa_aktif' => 30],
            ['nama' => 'C', 'kuota' => 30, 'harga' => 70000, 'masa_aktif' => 30],
            ['nama' => 'D', 'kuota' => 40, 'harga' => 80000, 'masa_aktif' => 30],
            ['nama' => 'E', 'kuota' => 50, 'harga' => 90000, 'masa_aktif' => 30],
        ];

        $hasil = (new SawService())->bandingkan($baris);

        $this->assertTrue($hasil['valid']);
        $this->assertCount(5, $hasil['hasil']);
    }

    public function test_harga_kosong_ditolak(): void
    {
        $baris = [
            ['nama' => 'A', 'kuota' => 15, 'harga' => '', 'masa_aktif' => 30],
            ['nama' => 'B', 'kuota' => 30, 'harga' => 80000, 'masa_aktif' => 30],
        ];

        $hasil = (new SawService())->bandingkan($baris);

        $this->assertFalse($hasil['valid']);
        $this->assertSame('Data A belum lengkap.', $hasil['pesan']);
    }

    public function test_harga_nol_ditolak(): void
    {
        $baris = [
            ['nama' => 'A', 'kuota' => 15, 'harga' => 50000, 'masa_aktif' => 30],
            ['nama' => 'B', 'kuota' => 30, 'harga' => 0, 'masa_aktif' => 30],
        ];

        $hasil = (new SawService())->bandingkan($baris);

        $this->assertFalse($hasil['valid']);
        $this->assertSame('Harga B harus lebih dari 0.', $hasil['pesan']);
    }

    public function test_masa_aktif_nol_ditolak(): void
    {
        $baris = [
            ['nama' => 'A', 'kuota' => 15, 'harga' => 50000, 'masa_aktif' => 30],
            ['nama' => 'B', 'kuota' => 30, 'harga' => 80000, 'masa_aktif' => 0],
        ];

        $hasil = (new SawService())->bandingkan($baris);

        $this->assertFalse($hasil['valid']);
        $this->assertSame('Masa aktif B minimal 1 hari.', $hasil['pesan']);
    }

    public function test_nama_kosong_memakai_nama_alternatif_sesuai_nomor_baris(): void
    {
        $baris = [
            ['nama' => '', 'kuota' => 0, 'harga' => 50000, 'masa_aktif' => 30],
            ['nama' => 'B', 'kuota' => 30, 'harga' => 80000, 'masa_aktif' => 30],
        ];

        $hasil = (new SawService())->bandingkan($baris);

        $this->assertFalse($hasil['valid']);
        $this->assertSame('Kuota Alternatif 1 minimal 1 GB.', $hasil['pesan']);
    }

    public function test_nilai_identik_mempertahankan_urutan_input(): void
    {
        $baris = [
            ['nama' => 'X', 'kuota' => 20, 'harga' => 60000, 'masa_aktif' => 30],
            ['nama' => 'Y', 'kuota' => 20, 'harga' => 60000, 'masa_aktif' => 30],
        ];

        $hasil = (new SawService())->bandingkan($baris);

        $this->assertTrue($hasil['valid']);
        $this->assertSame('X', $hasil['hasil'][0]['nama']);
        $this->assertSame('Y', $hasil['hasil'][1]['nama']);
        $this->assertSame(1, $hasil['hasil'][0]['peringkat']);
        $this->assertSame(2, $hasil['hasil'][1]['peringkat']);
    }
}
