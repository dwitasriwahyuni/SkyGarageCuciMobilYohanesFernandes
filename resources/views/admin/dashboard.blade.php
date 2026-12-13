<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Sky Garage</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #0d1725;
            color: #f8fafc;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #142337;
            padding: 28px 18px;
            border-right: 1px solid #293b50;
            overflow-y: auto;
        }

        .brand {
            text-align: center;
            padding: 15px 5px 35px;
            border-bottom: 1px solid #34465b;
            margin-bottom: 25px;
        }

        .brand h2 {
            color: #f59e0b;
            font-size: 24px;
            letter-spacing: 2px;
        }

        .brand p {
            font-size: 11px;
            color: #aab8c8;
            letter-spacing: 4px;
            margin-top: 5px;
        }

        .menu-title {
            color: #8092a8;
            font-size: 11px;
            margin: 20px 12px 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            color: #d5dfeb;
            text-decoration: none;
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 7px;
            transition: .3s;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #f59e0b;
            color: #142337;
        }

        .sidebar a span {
            margin-right: 10px;
        }

        .logout-form {
            margin-top: 30px;
        }

        .logout-button {
            width: 100%;
            padding: 14px;
            background: #26374b;
            color: white;
            border: 0;
            border-radius: 9px;
            text-align: left;
            cursor: pointer;
            font-size: 14px;
        }

        .logout-button:hover {
            background: #dc2626;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .topbar p {
            color: #9aabc0;
            font-size: 13px;
            margin-top: 5px;
        }

        .user {
            background: #1b2c41;
            padding: 12px 18px;
            border-radius: 10px;
            border: 1px solid #34465b;
            font-size: 13px;
        }

        .user strong {
            color: #fbbf24;
        }

        .welcome {
            background: linear-gradient(110deg, #172b43, #263c54);
            border: 1px solid #354b62;
            padding: 35px;
            border-radius: 16px;
            margin-bottom: 28px;
        }

        .welcome h2 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .welcome h2 span {
            color: #f59e0b;
        }

        .welcome p {
            color: #c0ccda;
            font-size: 14px;
            line-height: 1.7;
        }

        .welcome .tagline {
            color: #fbbf24;
            margin-top: 15px;
            font-weight: bold;
        }

        .section-title {
            font-size: 19px;
            margin-bottom: 18px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .card {
            padding: 24px;
            border-radius: 14px;
            border: 1px solid #34465b;
            background: #17283d;
        }

        .card .icon {
            font-size: 27px;
            margin-bottom: 18px;
        }

        .card h3 {
            font-size: 13px;
            color: #a9b8ca;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .card .number {
            font-size: 29px;
            font-weight: bold;
            color: #fbbf24;
        }

        .card small {
            display: block;
            color: #8193a9;
            margin-top: 8px;
        }

        .information {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .info-box {
            background: #17283d;
            border: 1px solid #34465b;
            padding: 24px;
            border-radius: 14px;
        }

        .info-box h3 {
            margin-bottom: 18px;
            color: #fbbf24;
        }

        .info-box p {
            color: #c1ccda;
            font-size: 14px;
            line-height: 2;
        }

        .status {
            display: inline-block;
            padding: 5px 12px;
            background: #14532d;
            color: #86efac;
            border-radius: 20px;
            font-size: 12px;
            margin-top: 12px;
        }

        .footer {
            text-align: center;
            color: #71849b;
            font-size: 12px;
            padding: 30px 0 10px;
        }

        @media(max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .cards,
            .information {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    @php
        $currentRoute = request()->route()->getName();
    @endphp

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <h2>SKY GARAGE</h2>
            <p>CUCI MOBIL</p>
        </div>

        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ $currentRoute === 'admin.dashboard' ? 'active' : '' }}">
            <span>▦</span> Dashboard
        </a>

        <a href="{{ route('admin.paket') }}"
           class="{{ $currentRoute === 'admin.paket' ? 'active' : '' }}">
            <span>▣</span> Data Paket
        </a>

        <a href="{{ route('admin.pelanggan') }}"
           class="{{ $currentRoute === 'admin.pelanggan' ? 'active' : '' }}">
            <span>♙</span> Data Pelanggan
        </a>

        <a href="{{ route('admin.antrean') }}"
           class="{{ $currentRoute === 'admin.antrean' ? 'active' : '' }}">
            <span>☷</span> Antrean Cuci
        </a>

        <a href="{{ route('admin.transaksi') }}"
           class="{{ $currentRoute === 'admin.transaksi' ? 'active' : '' }}">
            <span>▤</span> Transaksi
        </a>

        <a href="{{ route('admin.laporan') }}"
           class="{{ $currentRoute === 'admin.laporan' ? 'active' : '' }}">
            <span>▥</span> Laporan
        </a>

        <div class="menu-title">Akun</div>

        <form action="{{ route('logout') }}"
              method="POST"
              class="logout-form">
            @csrf

            <button type="submit" class="logout-button">
                ↪ Logout
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <header class="topbar">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Ringkasan pengelolaan Sky Garage Cuci Mobil</p>
            </div>

            <div class="user">
                Selamat datang,
                <strong>{{ Auth::user()->name }}</strong>
                <br>
                Role: {{ ucfirst(Auth::user()->role) }}
            </div>
        </header>

        <!-- WELCOME -->
        <section class="welcome">

            <h2>Selamat Datang di <span>Sky Garage!</span></h2>

            <p>
                Sistem Manajemen Cuci Mobil Sky Garage.
                Kelola pelanggan, paket layanan, antrean,
                dan transaksi melalui satu sistem.
            </p>

            <p class="tagline">
                Mobil Bersih, Perjalanan Lebih Nyaman!
            </p>

        </section>
<!-- STATISTIK -->
<h2 class="section-title">Ringkasan Dashboard</h2>

<section class="cards">

    <x-card class="card">
        <div class="icon">🚗</div>
        <h3>Total Pelanggan</h3>
        <div class="number">
            {{ $totalPelanggan ?? 0 }}
        </div>
        <small>Data pelanggan terdaftar</small>
    </x-card>

    <x-card class="card">
        <div class="icon">📋</div>
        <h3>Total Antrean</h3>
        <div class="number">
            {{ $totalAntrean ?? 0 }}
        </div>
        <small>Antrean yang tercatat</small>
    </x-card>

    <x-card class="card">
        <div class="icon">💰</div>
        <h3>Total Transaksi</h3>
        <div class="number">
            {{ $totalTransaksi ?? 0 }}
        </div>
        <small>Transaksi yang tercatat</small>
    </x-card>

</section>

        <!-- INFORMASI OPERASIONAL -->
        <h2 class="section-title">Informasi Operasional</h2>

        <section class="information">

            <div class="info-box">
                <h3>🕒 Jam Operasional</h3>

                <p>Jam buka: 09.00 WIB</p>
                <p>Jam tutup: 20.00 WIB</p>

                <span class="status">
                    ● Informasi Operasional
                </span>
            </div>

            <div class="info-box">
                <h3>📱 Layanan Pelanggan</h3>

                <p>Sky Garage Cuci Mobil</p>
                <p>Hubungi kami melalui WhatsApp.</p>
                <p>Informasi lokasi dan kontak dapat ditambahkan.</p>
            </div>

        </section>

        <div class="footer">
            © {{ date('Y') }} Sky Garage Cuci Mobil.
            All Rights Reserved.
        </div>

    </main>

</body>
</html>
