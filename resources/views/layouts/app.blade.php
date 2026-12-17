<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'PaketPas')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="situs-header">
        <nav class="navigasi" aria-label="Navigasi utama">
            <span class="merek">PaketPas</span>
            <ul class="daftar-menu">
                <li><a class="menu-aktif" href="#pilih" aria-current="page">Pilih Paket</a></li>
                <li><a href="#bandingkan">Bandingkan Paket</a></li>
                <li><a href="#riwayat">Riwayat</a></li>
            </ul>
        </nav>
    </header>

    <main class="isi">
        @yield('content')
    </main>
</body>
</html>
