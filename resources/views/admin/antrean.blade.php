<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrean Cuci | Sky Garage</title>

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
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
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
            letter-spacing: 2px;
        }

        .brand p {
            color: #aab8c8;
            font-size: 11px;
            letter-spacing: 4px;
            margin-top: 5px;
        }

        .menu-title {
            color: #8092a8;
            font-size: 11px;
            margin: 20px 12px 10px;
        }

        .sidebar a {
            display: block;
            color: #d5dfeb;
            text-decoration: none;
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 7px;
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

        .panel {
            background: #17283d;
            border: 1px solid #34465b;
            padding: 25px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .panel h2 {
            font-size: 19px;
            margin-bottom: 20px;
            color: #fbbf24;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            font-size: 13px;
            margin-bottom: 8px;
            color: #cbd5e1;
        }

        input, select {
            width: 100%;
            padding: 13px;
            border-radius: 8px;
            border: 1px solid #40536a;
            background: #0d1725;
            color: white;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #f59e0b;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
        }

        .btn-primary {
            background: #f59e0b;
            color: #142337;
        }

        .btn-update {
            background: #2563eb;
            color: white;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #34465b;
            font-size: 13px;
        }

        th {
            color: #fbbf24;
            background: #1b3049;
        }

        td {
            color: #d5dfeb;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            background: #334155;
            color: #e2e8f0;
        }

        .status-menunggu_konfirmasi {
            background: #78350f;
            color: #fde68a;
        }

        .status-dikonfirmasi {
            background: #1e3a8a;
            color: #bfdbfe;
        }

        .status-menunggu {
            background: #713f12;
            color: #fef08a;
        }

        .status-diproses {
            background: #164e63;
            color: #a5f3fc;
        }

        .status-selesai {
            background: #14532d;
            color: #86efac;
        }

        .status-dibatalkan {
            background: #7f1d1d;
            color: #fecaca;
        }

        .alert {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #14532d;
            color: #86efac;
        }

        .error {
            background: #7f1d1d;
            color: #fecaca;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #9aabc0;
        }

        .footer {
            text-align: center;
            color: #71849b;
            font-size: 12px;
            padding: 30px 0 10px;
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <h2>SKY GARAGE</h2>
        <p>CUCI MOBIL</p>
    </div>

    <div class="menu-title">Menu Utama</div>

    <a href="{{ route('admin.dashboard') }}">
        <span>▦</span> Dashboard
    </a>

    <a href="{{ route('admin.paket') }}">
        <span>▣</span> Data Paket
    </a>

    <a href="{{ route('admin.pelanggan') }}">
        <span>♙</span> Data Pelanggan
    </a>

    <a href="{{ route('admin.antrean') }}" class="active">
        <span>☷</span> Antrean Cuci
    </a>

    <a href="{{ route('admin.transaksi') }}">
        <span>▤</span> Transaksi
    </a>

    <a href="{{ route('admin.laporan') }}">
        <span>▥</span> Laporan
    </a>

    <div class="menu-title">Akun</div>

    <form action="{{ route('logout') }}" method="POST"
          class="logout-form">
        @csrf
        <button type="submit" class="logout-button">
            ↪ Logout
        </button>
    </form>

</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h1>Antrean Cuci</h1>
            <p>Kelola dan pantau antrean kendaraan pelanggan</p>
        </div>

        <div class="user">
            Selamat datang,
            <strong>{{ Auth::user()->name }}</strong>
            <br>
            Role: {{ ucfirst(Auth::user()->role) }}
        </div>
    </header>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM TAMBAH ANTREAN -->

    <section class="panel">

        <h2>＋ Tambah Antrean Baru</h2>

        <form action="{{ route('admin.antrean.store') }}"
              method="POST">

            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Pilih Pelanggan *</label>

                    <select name="customer_id" required>
                        <option value="">-- Pilih Pelanggan --</option>

                        @foreach($pelanggan as $item)
                            <option value="{{ $item->id }}"
                                {{ old('customer_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_pelanggan }} - {{ $item->no_wa }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Pilih Paket Cuci *</label>

                    <select name="package_id" required>
                        <option value="">-- Pilih Paket --</option>

                        @foreach($paket as $item)
                            <option value="{{ $item->id }}"
                                {{ old('package_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_paket }} - Rp{{ number_format($item->harga, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Nomor Plat Kendaraan *</label>

                    <input type="text"
                           name="plat_nomor"
                           value="{{ old('plat_nomor') }}"
                           placeholder="Contoh: B 1234 ABC"
                           required>
                </div>

                <div class="form-group">
                    <label>Tanggal Antrean *</label>

                    <input type="date"
                           name="tanggal_antrean"
                           value="{{ old('tanggal_antrean') }}"
                           min="{{ date('Y-m-d') }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Waktu Antrean *</label>

                    <input type="time"
                           name="waktu_diminta"
                           value="{{ old('waktu_diminta') }}"
                           required>
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Antrean
            </button>

        </form>

        @if($pelanggan->isEmpty())
            <p style="color:#fbbf24; margin-top:15px; font-size:13px;">
                Belum ada pelanggan. Tambahkan pelanggan terlebih dahulu.
            </p>
        @endif

        @if($paket->isEmpty())
            <p style="color:#fbbf24; margin-top:10px; font-size:13px;">
                Belum ada paket aktif. Tambahkan paket terlebih dahulu.
            </p>
        @endif

    </section>

    <!-- DAFTAR ANTREAN -->

    <section class="panel">

        <h2>Daftar Antrean Kendaraan</h2>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Antrean</th>
                        <th>Pelanggan</th>
                        <th>WhatsApp</th>
                        <th>Paket</th>
                        <th>Plat Nomor</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th>Ubah Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($antrean as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->kode_antrean }}</td>

                            <td>{{ $item->nama_pelanggan }}</td>

                            <td>{{ $item->no_wa }}</td>

                            <td>{{ $item->nama_paket }}</td>

                            <td>{{ $item->plat_nomor }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_antrean)->format('d-m-Y') }}
                            </td>

                            <td>{{ $item->waktu_diminta }}</td>

                            <td>
                                <span class="status status-{{ $item->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                </span>
                            </td>

                            <td>

                                <form action="{{ route('admin.antrean.status', $item->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('PUT')

                                    <select name="status"
                                            onchange="this.form.submit()"
                                            style="min-width:145px; padding:8px; font-size:12px;">

                                        @foreach([
                                            'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
                                            'dikonfirmasi' => 'Dikonfirmasi',
                                            'menunggu' => 'Menunggu',
                                            'diproses' => 'Diproses',
                                            'selesai' => 'Selesai',
                                            'dibatalkan' => 'Dibatalkan'
                                        ] as $value => $label)

                                            <option value="{{ $value }}"
                                                {{ $item->status === $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>

                                        @endforeach

                                    </select>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="empty">
                                Belum ada antrean kendaraan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p style="margin-top:20px; color:#9aabc0; font-size:13px;">
            Total antrean: {{ $antrean->count() }}
        </p>

    </section>

    <div class="footer">
        © {{ date('Y') }} Sky Garage Cuci Mobil. All Rights Reserved.
    </div>

</main>

</body>
</html>
