<?php

namespace App\Http\Controllers;

use App\Http\Requests\BandingkanRequest;
use App\Http\Requests\PilihPaketRequest;
use App\Services\PaketService;
use App\Services\RiwayatService;
use App\Services\SawService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function __construct(
        private readonly PaketService $paketService,
        private readonly SawService $sawService,
        private readonly RiwayatService $riwayatService,
    ) {
    }

    /**
     * Menampilkan form. Nilai awal kolom diambil dari query string (?gb=12)
     * dan data contoh SawService dipakai bila ?contoh=saw.
     */
    public function index(Request $request): View
    {
        return $this->tampil([
            'gb' => $request->query('gb'),
            'alt' => $request->query('contoh') === 'saw' ? SawService::CONTOH : [],
        ]);
    }

    /**
     * Mengirim kebutuhan kuota ke PaketService, mencatat riwayat bila valid,
     * lalu menampilkan hasilnya pada view yang sama.
     */
    public function pilih(PilihPaketRequest $request): View
    {
        $gb = $request->integer('gb');
        $hasil = $this->paketService->pilihPaket($gb);

        $this->riwayatService->tambah($gb, $hasil);

        return $this->tampil([
            'gb' => $gb,
            'hasil' => $hasil,
        ]);
    }

    /**
     * Memproses perbandingan alternatif paket dengan metode SAW.
     */
    public function bandingkan(BandingkanRequest $request): View
    {
        $alt = $request->input('alt', []);
        $hasilSaw = $this->sawService->bandingkan($alt);

        return $this->tampil([
            'alt' => $alt,
            'hasilSaw' => $hasilSaw,
        ]);
    }

    /**
     * Menghapus riwayat pencarian dari session.
     */
    public function hapusRiwayat(): RedirectResponse
    {
        $this->riwayatService->hapus();

        return redirect()->route('paket.index');
    }

    /**
     * Menampilkan halaman utama dengan nilai bawaan yang digabung data tambahan.
     */
    private function tampil(array $data): View
    {
        return view('paket.index', array_merge([
            'gb' => null,
            'hasil' => null,
            'alt' => [],
            'hasilSaw' => null,
            'riwayat' => $this->riwayatService->semua(),
            'daftarPaket' => PaketService::DAFTAR_PAKET,
        ], $data));
    }
}
