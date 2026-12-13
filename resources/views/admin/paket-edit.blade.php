<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket | Sky Garage</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #0d1725;
            color: white;
            padding: 30px;
            margin: 0;
        }

        .container {
            max-width: 700px;
            margin: 30px auto;
            background: #17283d;
            padding: 30px;
            border: 1px solid #34465b;
            border-radius: 15px;
        }

        h1 {
            color: #fbbf24;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #9aabc0;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            color: #cbd5e1;
        }

        input, textarea {
            width: 100%;
            padding: 13px;
            background: #0d1725;
            border: 1px solid #34465b;
            border-radius: 8px;
            color: white;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #f59e0b;
        }

        input[type="checkbox"] {
            width: auto;
            margin-right: 8px;
        }

        .error {
            color: #fca5a5;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            background: #7f1d1d;
            padding: 12px;
            border-radius: 8px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        button, .back {
            padding: 13px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
        }

        button {
            background: #f59e0b;
            color: #142337;
        }

        .back {
            background: #34465b;
            color: white;
        }

        button:hover {
            background: #fbbf24;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Paket Cuci Mobil</h1>

    <p class="subtitle">
        Perbarui informasi paket layanan Sky Garage.
    </p>

    @if($errors->any())
        <div class="alert">
            <strong>Terjadi kesalahan:</strong>

            @foreach($errors->all() as $error)
                <p class="error">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.paket.update', $package->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Nama Paket</label>

        <input type="text"
               name="nama_paket"
               value="{{ old('nama_paket', $package->nama_paket) }}"
               required>

        <label>Deskripsi Paket</label>

        <textarea name="deskripsi"
                  rows="4">{{ old('deskripsi', $package->deskripsi) }}</textarea>

        <label>Harga Paket (Rp)</label>

        <input type="number"
               name="harga"
               min="0"
               value="{{ old('harga', $package->harga) }}"
               required>

        <label>Estimasi Pengerjaan (Menit)</label>

        <input type="number"
               name="estimasi_menit"
               min="1"
               value="{{ old('estimasi_menit', $package->estimasi_menit) }}"
               required>

        <label>
            <input type="checkbox"
                   name="is_active"
                   value="1"
                   @checked(old('is_active', $package->is_active))>
            Paket Aktif
        </label>

        <div class="buttons">

            <button type="submit">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.paket') }}"
               class="back">
                Kembali
            </a>

        </div>

    </form>

</div>

</body>
</html>
