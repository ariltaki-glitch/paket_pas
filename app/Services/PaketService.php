<?php

namespace App\Services;

class PaketService
{
    public const BATAS_MIN = 1;
    public const BATAS_MAX = 60;

    /** Ukuran paket (GB) => harga (Rp). Dipakai untuk tampilan dan harga. */
    public const DAFTAR_PAKET = [
        5 => 25000,
        15 => 50000,
        30 => 80000,
        60 => 120000,
    ];

    /**
     * Memilih paket data termurah yang mencukupi kebutuhan kuota.
     *
     * @return array{valid: bool, pesan: string, paket_gb: ?int, harga: ?int, sisa_gb: ?int}
     */
    public function pilihPaket(int $kebutuhanGb): array
    {
        if ($kebutuhanGb < self::BATAS_MIN) {            // keputusan 1
            return $this->tidakValid('Kebutuhan minimal 1 GB.');
        } elseif ($kebutuhanGb > self::BATAS_MAX) {      // keputusan 2
            return $this->tidakValid('Kebutuhan maksimal 60 GB.');
        } elseif ($kebutuhanGb <= 5) {                   // keputusan 3
            return $this->paket(5, $kebutuhanGb);
        } elseif ($kebutuhanGb <= 15) {                  // keputusan 4
            return $this->paket(15, $kebutuhanGb);
        } elseif ($kebutuhanGb <= 30) {                  // keputusan 5
            return $this->paket(30, $kebutuhanGb);
        } else {
            return $this->paket(60, $kebutuhanGb);
        }
    }

    private function paket(int $paketGb, int $kebutuhanGb): array
    {
        return [
            'valid' => true,
            'pesan' => 'Paket ' . $paketGb . ' GB mencukupi kebutuhan Anda.',
            'paket_gb' => $paketGb,
            'harga' => self::DAFTAR_PAKET[$paketGb],
            'sisa_gb' => $paketGb - $kebutuhanGb,
        ];
    }

    private function tidakValid(string $pesan): array
    {
        return [
            'valid' => false,
            'pesan' => $pesan,
            'paket_gb' => null,
            'harga' => null,
            'sisa_gb' => null,
        ];
    }
}
