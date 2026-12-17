<?php

namespace App\Services;

class RiwayatService
{
    public const KUNCI = 'riwayat_pencarian';
    public const MAKS = 5;

    public function semua(): array
    {
        return session(self::KUNCI, []);
    }

    /** Hanya hasil valid yang disimpan; terbaru di urutan pertama. */
    public function tambah(int $kebutuhanGb, array $hasil): void
    {
        if (! $hasil['valid']) {
            return;
        }

        $riwayat = $this->semua();

        array_unshift($riwayat, [
            'kebutuhan_gb' => $kebutuhanGb,
            'paket_gb' => $hasil['paket_gb'],
            'harga' => $hasil['harga'],
            'sisa_gb' => $hasil['sisa_gb'],
        ]);

        session([self::KUNCI => array_slice($riwayat, 0, self::MAKS)]);
    }

    public function hapus(): void
    {
        session()->forget(self::KUNCI);
    }
}
