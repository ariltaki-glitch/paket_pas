<?php

namespace App\Services;

class SawService
{
    public const KUOTA_MIN = 1;
    public const KUOTA_MAX = 100;
    public const JUMLAH_MIN = 2;
    public const JUMLAH_MAX = 5;

    public const BOBOT_KUOTA = 0.3;       // benefit
    public const BOBOT_HARGA = 0.5;       // cost
    public const BOBOT_MASA_AKTIF = 0.2;  // benefit

    public const CONTOH = [
        ['nama' => 'A', 'kuota' => 15, 'harga' => 50000, 'masa_aktif' => 30],
        ['nama' => 'B', 'kuota' => 30, 'harga' => 80000, 'masa_aktif' => 30],
        ['nama' => 'C', 'kuota' => 10, 'harga' => 44000, 'masa_aktif' => 15],
    ];

    public function bandingkan(array $baris): array
    {
        $terisi = $this->saring($baris);

        if (count($terisi) < self::JUMLAH_MIN) {
            return $this->tidakValid('Isi minimal 2 alternatif.');
        }

        if (count($terisi) > self::JUMLAH_MAX) {
            return $this->tidakValid('Maksimal 5 alternatif.');
        }

        $galat = $this->periksa($terisi);

        if ($galat !== null) {
            return $this->tidakValid($galat);
        }

        $hasil = $this->hitung($terisi);

        return [
            'valid' => true,
            'pesan' => 'Perbandingan selesai.',
            'hasil' => $hasil,
            'terbaik' => $hasil[0]['nama'],
        ];
    }

    private function saring(array $baris): array
    {
        $terisi = [];
        $nomor = 0;

        foreach ($baris as $b) {
            $nomor++;
            $nama = trim((string) ($b['nama'] ?? ''));
            $kuota = $b['kuota'] ?? null;
            $harga = $b['harga'] ?? null;
            $masa = $b['masa_aktif'] ?? null;

            if ($nama === '' && $this->kosong($kuota) && $this->kosong($harga) && $this->kosong($masa)) {
                continue;
            }

            $terisi[] = [
                'nama' => $nama === '' ? 'Alternatif ' . $nomor : $nama,
                'kuota' => $kuota,
                'harga' => $harga,
                'masa_aktif' => $masa,
            ];
        }

        return $terisi;
    }

    private function kosong(mixed $nilai): bool
    {
        return $nilai === null || $nilai === '';
    }

    private function periksa(array $terisi): ?string
    {
        foreach ($terisi as $a) {
            $nama = $a['nama'];

            if ($this->kosong($a['kuota']) || $this->kosong($a['harga']) || $this->kosong($a['masa_aktif'])) {
                return 'Data ' . $nama . ' belum lengkap.';
            }

            $kuota = (int) $a['kuota'];

            if ($kuota < self::KUOTA_MIN) {
                return 'Kuota ' . $nama . ' minimal 1 GB.';
            }

            if ($kuota > self::KUOTA_MAX) {
                return 'Kuota ' . $nama . ' maksimal 100 GB.';
            }

            if ((int) $a['harga'] < 1) {
                return 'Harga ' . $nama . ' harus lebih dari 0.';
            }

            if ((int) $a['masa_aktif'] < 1) {
                return 'Masa aktif ' . $nama . ' minimal 1 hari.';
            }
        }

        return null;
    }

    private function hitung(array $terisi): array
    {
        $kuotaMaks = max(array_map(fn ($a) => (int) $a['kuota'], $terisi));
        $hargaMin = min(array_map(fn ($a) => (int) $a['harga'], $terisi));
        $masaMaks = max(array_map(fn ($a) => (int) $a['masa_aktif'], $terisi));

        $hasil = [];

        foreach ($terisi as $a) {
            $skor = self::BOBOT_KUOTA * ((int) $a['kuota'] / $kuotaMaks)
                + self::BOBOT_HARGA * ($hargaMin / (int) $a['harga'])
                + self::BOBOT_MASA_AKTIF * ((int) $a['masa_aktif'] / $masaMaks);

            $hasil[] = [
                'nama' => $a['nama'],
                'kuota' => (int) $a['kuota'],
                'harga' => (int) $a['harga'],
                'masa_aktif' => (int) $a['masa_aktif'],
                'skor' => round($skor, 4),
            ];
        }

        usort($hasil, fn ($x, $y) => $y['skor'] <=> $x['skor']);

        foreach ($hasil as $i => $h) {
            $hasil[$i]['peringkat'] = $i + 1;
        }

        return $hasil;
    }

    private function tidakValid(string $pesan): array
    {
        return [
            'valid' => false,
            'pesan' => $pesan,
            'hasil' => [],
            'terbaik' => null,
        ];
    }
}
