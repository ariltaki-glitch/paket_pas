@extends('layouts.app')

@section('judul', 'PaketPas - Pemilih Paket Data Termurah')

@section('content')
    <div class="kepala-halaman">
        <h1>Pemilih Paket Data Termurah</h1>
        <p class="pengantar">
            Masukkan kebutuhan kuota internet Anda per bulan, lalu sistem memilih paket
            termurah yang mencukupi kebutuhan tersebut.
        </p>
    </div>

    <section id="pilih" class="kartu kartu-utama" aria-labelledby="judul-form">
        <div class="pilih-grid">
            <div class="pilih-utama">
                <h2 id="judul-form" class="judul-bagian">Cek paket Anda</h2>

                <form method="POST" action="{{ route('paket.pilih') }}" novalidate>
                    @csrf

                    <div class="kolom-input">
                        <label for="gb">Kebutuhan kuota per bulan (GB)</label>
                        <input type="text" id="gb" name="gb" inputmode="numeric" autocomplete="off" value="{{ old('gb', $gb) }}">
                    </div>

                    @error('gb')
                        <p id="galat" class="galat" role="alert">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="tombol-utama">Pilih Paket</button>
                </form>

                <div class="contoh">
                    <span class="label-contoh">Coba contoh:</span>
                    <a class="tombol-contoh" href="{{ route('paket.index', ['gb' => 3]) }}">3 GB</a>
                    <a class="tombol-contoh" href="{{ route('paket.index', ['gb' => 12]) }}">12 GB</a>
                    <a class="tombol-contoh" href="{{ route('paket.index', ['gb' => 20]) }}">20 GB</a>
                    <a class="tombol-contoh" href="{{ route('paket.index', ['gb' => 45]) }}">45 GB</a>
                </div>

                @if ($hasil !== null)
                    <div id="hasil" role="status" data-status="{{ $hasil['valid'] ? 'sukses' : 'ditolak' }}" class="hasil">
                        @if ($hasil['valid'])
                            <p id="hasil-paket">Paket {{ $hasil['paket_gb'] }} GB</p>
                            <p id="hasil-harga">Rp{{ number_format($hasil['harga'], 0, ',', '.') }}</p>
                            <p id="hasil-sisa">Sisa kuota {{ $hasil['sisa_gb'] }} GB</p>
                        @else
                            <p id="hasil-pesan">{{ $hasil['pesan'] }}</p>
                        @endif
                    </div>
                @endif
            </div>

            <aside class="daftar-paket-panel" aria-labelledby="judul-daftar-paket">
                <h2 id="judul-daftar-paket" class="judul-bagian judul-kecil">Daftar paket</h2>
                <div class="tabel-bingkai">
                    <table class="tabel-paket">
                        <thead>
                            <tr>
                                <th scope="col">Paket</th>
                                <th scope="col">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($daftarPaket as $ukuranGb => $harga)
                                <tr>
                                    <td>Paket {{ $ukuranGb }} GB</td>
                                    <td>Rp{{ number_format($harga, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </aside>
        </div>
    </section>

    <hr class="pemisah-fitur" aria-hidden="true">

    <section id="bandingkan" class="kartu" aria-labelledby="judul-bandingkan">
        <h2 id="judul-bandingkan" class="judul-bagian">Bandingkan Paket Pilihan Sendiri</h2>
        <p class="pengantar-kartu">
            Isi 2 sampai 5 alternatif paket yang Anda temukan sendiri. Sistem meranking
            alternatif dengan metode SAW lalu menampilkan peringkat, skor, dan rekomendasi.
        </p>

        <form id="form-bandingkan" method="POST" action="{{ route('saw.proses') }}" novalidate>
            @csrf

            @for ($n = 1; $n <= 5; $n++)
                @php $i = $n - 1; @endphp
                <div class="baris-alternatif">
                    <p class="nomor-alternatif">Alternatif {{ $n }}</p>
                    <div class="kolom-input">
                        <label for="alt-{{ $n }}-nama">Nama</label>
                        <input type="text" id="alt-{{ $n }}-nama" name="alt[{{ $i }}][nama]" autocomplete="off" value="{{ old('alt.' . $i . '.nama', $alt[$i]['nama'] ?? '') }}">
                    </div>
                    <div class="kolom-input">
                        <label for="alt-{{ $n }}-kuota">Kuota (GB)</label>
                        <input type="text" id="alt-{{ $n }}-kuota" name="alt[{{ $i }}][kuota]" inputmode="numeric" autocomplete="off" value="{{ old('alt.' . $i . '.kuota', $alt[$i]['kuota'] ?? '') }}">
                    </div>
                    <div class="kolom-input">
                        <label for="alt-{{ $n }}-harga">Harga (Rp)</label>
                        <input type="text" id="alt-{{ $n }}-harga" name="alt[{{ $i }}][harga]" inputmode="numeric" autocomplete="off" value="{{ old('alt.' . $i . '.harga', $alt[$i]['harga'] ?? '') }}">
                    </div>
                    <div class="kolom-input">
                        <label for="alt-{{ $n }}-masa">Masa aktif (hari)</label>
                        <input type="text" id="alt-{{ $n }}-masa" name="alt[{{ $i }}][masa_aktif]" inputmode="numeric" autocomplete="off" value="{{ old('alt.' . $i . '.masa_aktif', $alt[$i]['masa_aktif'] ?? '') }}">
                    </div>
                </div>
            @endfor

            @php
                $pesanGalatSaw = [];
                foreach ($errors->getBag('default')->messages() as $kunci => $pesan) {
                    if ($kunci === 'alt' || str_starts_with($kunci, 'alt.')) {
                        foreach ($pesan as $satu) {
                            $pesanGalatSaw[] = $satu;
                        }
                    }
                }
            @endphp
            @if (count($pesanGalatSaw) > 0)
                <div id="galat-saw" class="galat" role="alert">
                    @foreach ($pesanGalatSaw as $pesan)
                        <p>{{ $pesan }}</p>
                    @endforeach
                </div>
            @endif

            <div class="aksi-bandingkan">
                <button type="submit" class="tombol-utama">Bandingkan</button>
                <a class="tautan-contoh" href="{{ route('paket.index', ['contoh' => 'saw']) }}">Isi contoh data</a>
            </div>
        </form>

        <h3>Kriteria dan bobot</h3>
        <div class="tabel-bingkai">
            <table class="tabel-paket tabel-bobot">
                <thead>
                    <tr>
                        <th scope="col">Kriteria</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Bobot</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Harga (Rp)</td>
                        <td>cost (makin murah makin baik)</td>
                        <td>0,5</td>
                    </tr>
                    <tr>
                        <td>Kuota (GB)</td>
                        <td>benefit (makin besar makin baik)</td>
                        <td>0,3</td>
                    </tr>
                    <tr>
                        <td>Masa aktif (hari)</td>
                        <td>benefit (makin lama makin baik)</td>
                        <td>0,2</td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if ($hasilSaw !== null)
            <div id="hasil-saw" role="status" data-status="{{ $hasilSaw['valid'] ? 'sukses' : 'ditolak' }}" class="hasil">
                @if ($hasilSaw['valid'])
                    <p id="rekomendasi">Rekomendasi: {{ $hasilSaw['terbaik'] }}</p>
                    <div class="tabel-gulir">
                        <table id="tabel-peringkat" class="tabel-paket tabel-peringkat">
                            <thead>
                                <tr>
                                    <th scope="col">Peringkat</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Kuota</th>
                                    <th scope="col">Harga</th>
                                    <th scope="col">Masa aktif</th>
                                    <th scope="col">Skor</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hasilSaw['hasil'] as $baris)
                                    <tr data-peringkat="{{ $baris['peringkat'] }}">
                                        <td>{{ $baris['peringkat'] }}</td>
                                        <td>{{ $baris['nama'] }}</td>
                                        <td>{{ $baris['kuota'] }} GB</td>
                                        <td>Rp{{ number_format($baris['harga'], 0, ',', '.') }}</td>
                                        <td>{{ $baris['masa_aktif'] }} hari</td>
                                        <td>{{ number_format($baris['skor'], 4, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p id="hasil-saw-pesan">{{ $hasilSaw['pesan'] }}</p>
                @endif
            </div>
        @endif
    </section>

    <hr class="pemisah-fitur" aria-hidden="true">

    <section id="riwayat" class="kartu" aria-labelledby="judul-riwayat">
        <h2 id="judul-riwayat" class="judul-bagian">Riwayat Pencarian</h2>

        @if (count($riwayat) > 0)
            <ul class="daftar-riwayat">
                @foreach ($riwayat as $item)
                    <li class="riwayat-item" data-kebutuhan="{{ $item['kebutuhan_gb'] }}">{{ $item['kebutuhan_gb'] }} GB → Paket {{ $item['paket_gb'] }} GB (Rp{{ number_format($item['harga'], 0, ',', '.') }}), sisa {{ $item['sisa_gb'] }} GB</li>
                @endforeach
            </ul>

            <form method="POST" action="{{ route('riwayat.hapus') }}">
                @csrf
                <button type="submit" id="hapus-riwayat" class="tombol-kedua">Hapus riwayat</button>
            </form>
        @else
            <p id="riwayat-kosong">Belum ada riwayat pencarian.</p>
        @endif
    </section>
@endsection
