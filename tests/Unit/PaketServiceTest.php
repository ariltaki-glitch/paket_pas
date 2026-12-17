<?php

namespace Tests\Unit;

use App\Services\PaketService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PaketServiceTest extends TestCase
{
    /**
     * Hasil yang diharapkan sudah dihitung dari aturan bisnis dan tidak boleh
     * disesuaikan dengan hasil kode.
     *
     * Kolom: kebutuhan (GB), valid, paket (GB), harga (Rp), sisa (GB) atau pesan.
     */
    public static function dataPilihPaket(): array
    {
        return [
            '0 GB ditolak' => [0, false, null, null, 'Kebutuhan minimal 1 GB.'],
            '1 GB batas bawah' => [1, true, 5, 25000, 4],
            '2 GB di dalam batas bawah' => [2, true, 5, 25000, 3],
            '5 GB batas atas paket 5' => [5, true, 5, 25000, 0],
            '6 GB batas bawah paket 15' => [6, true, 15, 50000, 9],
            '15 GB batas atas paket 15' => [15, true, 15, 50000, 0],
            '16 GB batas bawah paket 30' => [16, true, 30, 80000, 14],
            '30 GB batas atas paket 30' => [30, true, 30, 80000, 0],
            '31 GB batas bawah paket 60' => [31, true, 60, 120000, 29],
            '59 GB di dalam batas atas' => [59, true, 60, 120000, 1],
            '60 GB batas atas' => [60, true, 60, 120000, 0],
            '61 GB ditolak' => [61, false, null, null, 'Kebutuhan maksimal 60 GB.'],
            '-1 GB ditolak' => [-1, false, null, null, 'Kebutuhan minimal 1 GB.'],
            '3 GB contoh' => [3, true, 5, 25000, 2],
            '12 GB contoh' => [12, true, 15, 50000, 3],
            '20 GB contoh' => [20, true, 30, 80000, 10],
            '45 GB contoh' => [45, true, 60, 120000, 15],
        ];
    }

    #[DataProvider('dataPilihPaket')]
    public function test_pilih_paket(
        int $kebutuhanGb,
        bool $valid,
        ?int $paketGb,
        ?int $harga,
        int|string $sisaAtauPesan
    ): void {
        $hasil = (new PaketService())->pilihPaket($kebutuhanGb);

        $this->assertSame($valid, $hasil['valid']);
        $this->assertSame($paketGb, $hasil['paket_gb']);
        $this->assertSame($harga, $hasil['harga']);

        if ($valid) {
            $this->assertSame($sisaAtauPesan, $hasil['sisa_gb']);
            $this->assertSame(
                'Paket ' . $paketGb . ' GB mencukupi kebutuhan Anda.',
                $hasil['pesan']
            );
        } else {
            $this->assertSame($sisaAtauPesan, $hasil['pesan']);
            $this->assertNull($hasil['sisa_gb']);
        }
    }
}
