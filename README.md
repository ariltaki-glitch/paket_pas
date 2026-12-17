# PaketPas

PaketPas adalah aplikasi web sederhana untuk memilih paket data internet termurah
yang mencukupi kebutuhan kuota bulanan. Pengguna cukup memasukkan kebutuhan kuota
dalam GB, lalu sistem langsung menampilkan paket termurah beserta harga dan sisa
kuotanya.

Aplikasi ini dibuat untuk tugas mata kuliah **Implementasi & Pengujian Perangkat
Lunak** dan akan dilanjutkan untuk UTS (Black-Box Testing dengan analisis nilai
batas) serta UAS (White-Box Testing dengan Basis Path Testing).

## Identitas pembuat

- Nama: Mohammad Fachril Taki
- NIM: 531424086
- Kelas: SI D

## Masalah dan pengguna

Pengguna aplikasi ini adalah mahasiswa, terutama anak kos, yang membeli kuota
internet sendiri setiap bulan. Mereka sering bingung memilih paket data: takut
memilih paket terlalu besar sehingga membayar kuota berlebih, atau memilih paket
terlalu kecil sehingga kuota habis sebelum akhir bulan.

Tujuan pengguna adalah mengetahui paket termurah yang mencukupi kebutuhannya
dengan sekali input, tanpa harus membandingkan paket satu per satu secara manual.

## Fitur utama

Aplikasi ini memiliki tiga fitur:

1. **Pemilih Paket Data Termurah** (fitur 1): memilih paket termurah yang mencukupi kebutuhan kuota.
2. **Bandingkan Paket Pilihan Sendiri** (fitur 2): meranking 2–5 alternatif paket dengan metode SAW.
3. **Riwayat Pencarian** (fitur 3): menyimpan sampai 5 pencarian valid terakhir di session.

### Fitur 1: Pemilih Paket Data Termurah

Pengguna mengisi
kebutuhan kuota per bulan (bilangan bulat, GB), menekan tombol **Pilih Paket**, lalu
sistem menampilkan paket termurah yang mencukupi, harganya, dan sisa kuota. Angka di
luar rentang yang diizinkan ditolak dengan pesan yang jelas.

### Aturan bisnis

| Kebutuhan (GB) | Paket yang dipilih | Harga |
| --- | --- | --- |
| kurang dari 1 | Ditolak: "Kebutuhan minimal 1 GB." | - |
| 1 sampai 5 | Paket 5 GB | Rp25.000 |
| 6 sampai 15 | Paket 15 GB | Rp50.000 |
| 16 sampai 30 | Paket 30 GB | Rp80.000 |
| 31 sampai 60 | Paket 60 GB | Rp120.000 |
| lebih dari 60 | Ditolak: "Kebutuhan maksimal 60 GB." | - |

Sisa kuota = ukuran paket dikurangi kebutuhan.

Contoh: kebutuhan 12 GB menghasilkan **Paket 15 GB**, **Rp50.000**, dengan
**sisa kuota 3 GB**.

Selain kolom input, halaman menyediakan tombol contoh 3 GB, 12 GB, 20 GB, dan 45 GB
yang mengisi kolom lewat tautan `/?gb=12` (tanpa JavaScript). Validasi tipe dilakukan
di server: isian kosong, bukan angka, atau desimal ditolak oleh validasi form,
sedangkan angka negatif dan angka di luar 1-60 ditolak oleh logika layanan.

## Fitur 2: Bandingkan Paket Pilihan Sendiri (SAW)

Form fitur ini langsung tampil di kartu kedua halaman utama. Pengguna mengisi 2 sampai
5 alternatif paket (nama, kuota GB, harga Rp, masa aktif hari). Baris yang seluruhnya
kosong diabaikan. Sistem meranking alternatif dengan metode SAW (Simple Additive
Weighting), lalu menampilkan peringkat, skor, dan rekomendasi.

Kriteria dan bobot tetap:

| Kriteria | Jenis | Bobot |
| --- | --- | --- |
| Harga (Rp) | cost (makin murah makin baik) | 0,5 |
| Kuota (GB) | benefit (makin besar makin baik) | 0,3 |
| Masa aktif (hari) | benefit (makin lama makin baik) | 0,2 |

Rumus: untuk kriteria benefit, r = nilai / nilai terbesar di kolom itu; untuk kriteria
cost, r = nilai terkecil di kolom itu / nilai. Skor = jumlah (bobot × r), dibulatkan 4
angka desimal. Peringkat diurutkan dari skor tertinggi; jika skor sama, urutan input
dipertahankan.

Aturan:

- Minimal 2 alternatif terisi, maksimal 5 alternatif.
- Kuota tiap alternatif 1 sampai 100 GB.
- Harga minimal 1.
- Masa aktif minimal 1 hari.
- Baris yang terisi harus lengkap (kuota, harga, masa aktif).
- Pesan penolakan ditampilkan di halaman; rentang kuota, harga, dan masa aktif
  diperiksa oleh SawService.

Contoh hasil untuk data contoh A (15 GB, Rp50.000, 30 hari), B (30 GB, Rp80.000,
30 hari), C (10 GB, Rp44.000, 15 hari): A peringkat 1 dengan skor 0,7900, B
peringkat 2 dengan skor 0,7750, C peringkat 3 dengan skor 0,7000, dan rekomendasi A.

## Fitur 3: Riwayat Pencarian

Setiap pencarian valid di fitur 1 disimpan di session (bukan database): kebutuhan GB,
paket, harga, dan sisa kuota. Riwayat tampil di kartu ketiga, terbaru di atas, maksimal
5 item (yang lebih lama dibuang). Pencarian yang ditolak tidak disimpan. Riwayat hanya
memuat pencarian fitur 1; perbandingan fitur 2 tidak masuk riwayat. Tombol "Hapus
riwayat" mengosongkan riwayat.

## Prasyarat

- PHP 8.3 atau 8.4 (diuji dengan PHP 8.3.33)
- Composer (diuji dengan Composer 2.9.1)
- Git

## Cara menjalankan

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Lalu buka <http://127.0.0.1:8000> di peramban.

Aplikasi tidak memerlukan database, login, npm, maupun build Vite.

## Cara menjalankan tes

```sh
php artisan test
```

Tes menggunakan PHPUnit bawaan Laravel, bukan Pest.

## Pengujian UTS dan UAS

- Kasus uji UTS (Black-Box Testing dengan Analisis Nilai Batas): `docs/uts-kasus-uji.md`
- Jalur uji UAS (White-Box Testing dengan Basis Path Testing): `docs/uas-jalur-uji.md`

## Struktur folder penting

```
app/Services/PaketService.php              logika inti pemilihan paket
app/Services/SawService.php                logika fitur 2 (metode SAW)
app/Services/RiwayatService.php            logika fitur 3 (riwayat di session)
app/Http/Requests/PilihPaketRequest.php    validasi tipe input form
app/Http/Requests/BandingkanRequest.php    validasi tipe form bandingkan
app/Http/Controllers/PaketController.php   controller tipis (tanpa logika bisnis)
routes/web.php                             route paket.index, paket.pilih, saw.proses, riwayat.hapus
resources/views/layouts/app.blade.php      kerangka halaman dan menu navigasi
resources/views/paket/index.blade.php      form fitur 1, form fitur 2, riwayat, daftar paket
public/css/app.css                         satu-satunya berkas gaya halaman
tests/Unit/PaketServiceTest.php            tes unit aturan bisnis dan nilai batas
tests/Unit/SawServiceTest.php              tes unit fitur 2 dan nilai batas kuota
tests/Feature/PaketPasTest.php             tes fitur lewat HTTP
tests/Feature/UtsFiturTest.php             tes fitur 2 dan 3 lewat HTTP
docs/uts-kasus-uji.md                      dokumen kasus uji UTS
docs/uas-jalur-uji.md                      dokumen jalur uji UAS
```

## Catatan

- Aplikasi tanpa login: halaman utama langsung terbuka dan fitur langsung bisa dipakai.
- Aplikasi tanpa database: sesi, cache, dan antrean memakai berkas/sinkron, sehingga
  aplikasi dan seluruh tes tetap berjalan walaupun `database/database.sqlite` tidak ada.
- Daftar paket dan harga pada aplikasi ini adalah data contoh untuk pembelajaran, bukan
  tarif operator sungguhan.

## Bukti fitur berjalan

1. Halaman utama beserta form, tombol contoh, dan tabel daftar paket.

   ![Halaman utama PaketPas](docs/bukti-halaman-utama.png)

2. Hasil untuk kebutuhan 12 GB: Paket 15 GB, Rp50.000, sisa kuota 3 GB.

   ![Hasil 12 GB](docs/bukti-hasil-12gb.png)

3. Penolakan untuk kebutuhan 0 GB dengan pesan "Kebutuhan minimal 1 GB.".

   ![Penolakan 0 GB](docs/bukti-ditolak-0gb.png)


