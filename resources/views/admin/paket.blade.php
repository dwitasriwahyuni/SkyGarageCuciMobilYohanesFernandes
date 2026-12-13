<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Paket | Sky Garage</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #0d1725;
            color: #f8fafc;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            color: #fbbf24;
        }

        .subtitle {
            color: #9aabc0;
            margin-bottom: 25px;
        }

        .panel {
            background: #17283d;
            border: 1px solid #34465b;
            padding: 25px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 15px 0 8px;
            color: #cbd5e1;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            background: #0d1725;
            border: 1px solid #34465b;
            border-radius: 7px;
            color: white;
        }

        .checkbox {
            width: auto;
        }

        button, .btn {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            background: #f59e0b;
            color: #142337;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-back {
            background: #26374b;
            color: white;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #34465b;
        }

        th {
            color: #fbbf24;
            background: #142337;
        }

        .alert {
            background: #14532d;
            color: #bbf7d0;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .error {
            color: #fca5a5;
            font-size: 13px;
            margin-top: 5px;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .status {
            color: #86efac;
        }

        .inactive {
            color: #fca5a5;
        }

        @media(max-width: 700px) {
            body {
                padding: 15px;
            }

            .table-wrapper {
                overflow-x: auto;
            }

            table {
                min-width: 750px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('admin.dashboard') }}"
       class="btn btn-back">
        ← Kembali ke Dashboard
    </a>

    <h1>Data Paket Cuci Mobil</h1>
    <p class="subtitle">
        Kelola paket dan harga layanan Sky Garage.
    </p>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert" style="background:#7f1d1d;color:white;">
            <strong>Periksa kembali data:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM TAMBAH PAKET -->
    <div class="panel">

        <h2>+ Tambah Paket Baru</h2>

        <form action="{{ route('admin.paket.store') }}"
              method="POST">

            @csrf

            <label>Nama Paket</label>
            <input type="text"
                   name="nama_paket"
                   value="{{ old('nama_paket') }}"
                   placeholder="Contoh: Cuci Mobil Reguler"
                   required>

            <label>Deskripsi</label>
            <textarea name="deskripsi"
                      rows="3"
                      placeholder="Deskripsi layanan">{{ old('deskripsi') }}</textarea>

            <label>Harga (Rp)</label>
            <input type="number"
                   name="harga"
                   min="0"
                   value="{{ old('harga') }}"
                   placeholder="Contoh: 50000"
                   required>

            <label>Estimasi Pengerjaan (Menit)</label>
            <input type="number"
                   name="estimasi_menit"
                   min="1"
                   value="{{ old('estimasi_menit') }}"
                   placeholder="Contoh: 30"
                   required>

            <label>
                <input class="checkbox"
                       type="checkbox"
                       name="is_active"
                       value="1"
                       checked>
                Aktifkan Paket
            </label>

            <br><br>

            <button type="submit">
                Simpan Paket
            </button>

        </form>
    </div>

    <!-- DAFTAR PAKET -->
    <div class="panel">

        <h2>Daftar Paket</h2>

        <form action="{{ route('admin.paket') }}"
              method="GET"
              class="search">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama paket...">

            <button type="submit">Cari</button>

        </form>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Paket</th>
                        <th>Harga</th>
                        <th>Estimasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($packages as $index => $package)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $package->nama_paket }}</strong>
                                <br>
                                <small>
                                    {{ $package->deskripsi }}
                                </small>
                            </td>

                            <td>
                                Rp {{ number_format($package->harga, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $package->estimasi_menit }} menit
                            </td>

                            <td>
                                @if($package->is_active)
                                    <span class="status">Aktif</span>
                                @else
                                    <span class="inactive">Tidak Aktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="actions">

                                    <a href="{{ route('admin.paket.edit', $package->id) }}"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.paket.destroy', $package->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus paket ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" style="text-align:center;">
                                Belum ada data paket.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

    </div>

</div>

</body>
</html>
