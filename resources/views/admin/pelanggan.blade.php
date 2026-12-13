<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan | Sky Garage</title>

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

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            margin-bottom: 8px;
            color: #cbd5e1;
        }

        input, textarea {
            width: 100%;
            padding: 13px;
            border-radius: 8px;
            border: 1px solid #40536a;
            background: #0d1725;
            color: white;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #f59e0b;
        }

        textarea {
            resize: vertical;
            min-height: 85px;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
        }

        .btn-primary {
            background: #f59e0b;
            color: #142337;
        }

        .btn-primary:hover {
            background: #fbbf24;
        }

        .btn-edit {
            background: #2563eb;
            color: white;
        }

        .btn-delete {
            background: #dc2626;
            color: white;
        }

        .search {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search input {
            max-width: 350px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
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

        tr:hover td {
            background: #1b3049;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        details {
            min-width: 75px;
        }

        details summary {
            list-style: none;
            cursor: pointer;
        }

        .edit-form {
            margin-top: 12px;
            padding: 15px;
            background: #0d1725;
            border: 1px solid #40536a;
            border-radius: 9px;
            min-width: 230px;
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

    <a href="{{ route('admin.pelanggan') }}" class="active">
        <span>♙</span> Data Pelanggan
    </a>

    <a href="{{ route('admin.antrean') }}">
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
            <h1>Data Pelanggan</h1>
            <p>Kelola informasi pelanggan Sky Garage Cuci Mobil</p>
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

    <!-- FORM TAMBAH PELANGGAN -->

    <section class="panel">

        <h2>＋ Tambah Pelanggan Baru</h2>

        <form action="{{ route('admin.pelanggan.store') }}"
              method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Pelanggan *</label>
                    <input type="text"
                           name="nama_pelanggan"
                           value="{{ old('nama_pelanggan') }}"
                           placeholder="Masukkan nama pelanggan"
                           required>
                </div>

                <div class="form-group">
                    <label>Nomor WhatsApp *</label>
                    <input type="text"
                           name="no_wa"
                           value="{{ old('no_wa') }}"
                           placeholder="Contoh: 081234567890"
                           required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email">
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat"
                              placeholder="Masukkan alamat pelanggan">{{ old('alamat') }}</textarea>
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Pelanggan
            </button>

        </form>

    </section>

    <!-- TABEL PELANGGAN -->

    <section class="panel">

        <h2>Daftar Pelanggan</h2>

        <form action="{{ route('admin.pelanggan') }}"
              method="GET"
              class="search">

            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari nama atau nomor WhatsApp...">

            <button type="submit" class="btn btn-primary">
                Cari
            </button>

            <a href="{{ route('admin.pelanggan') }}"
               class="btn btn-edit">
                Reset
            </a>

        </form>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>WhatsApp</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pelanggan as $item)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->nama_pelanggan }}</td>

                            <td>{{ $item->no_wa }}</td>

                            <td>{{ $item->email ?? '-' }}</td>

                            <td>{{ $item->alamat ?? '-' }}</td>

                            <td>
                                <div class="actions">

                                    <details>
                                        <summary class="btn btn-edit">
                                            Edit
                                        </summary>

                                        <div class="edit-form">

                                            <form action="{{ route('admin.pelanggan.update', $item->id) }}"
                                                  method="POST">

                                                @csrf
                                                @method('PUT')

                                                <div class="form-group">
                                                    <label>Nama Pelanggan</label>
                                                    <input type="text"
                                                           name="nama_pelanggan"
                                                           value="{{ $item->nama_pelanggan }}"
                                                           required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Nomor WhatsApp</label>
                                                    <input type="text"
                                                           name="no_wa"
                                                           value="{{ $item->no_wa }}"
                                                           required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Email</label>
                                                    <input type="email"
                                                           name="email"
                                                           value="{{ $item->email }}">
                                                </div>

                                                <div class="form-group">
                                                    <label>Alamat</label>
                                                    <textarea name="alamat">{{ $item->alamat }}</textarea>
                                                </div>

                                                <button type="submit"
                                                        class="btn btn-primary">
                                                    Simpan Perubahan
                                                </button>

                                            </form>

                                        </div>
                                    </details>

                                    <form action="{{ route('admin.pelanggan.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada data pelanggan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p style="margin-top:20px; color:#9aabc0; font-size:13px;">
            Total pelanggan: {{ $pelanggan->count() }} orang
        </p>

    </section>

    <div class="footer">
        © {{ date('Y') }} Sky Garage Cuci Mobil. All Rights Reserved.
    </div>

</main>

</body>
</html>
