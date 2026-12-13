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
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f4f6;
            color: #1f2937;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #101820;
            color: white;
            position: fixed;
            padding: 25px 20px;
        }

        .brand {
            color: #e5a000;
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 8px;
        }

        .sidebar a:hover {
            background: #293642;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .logout button {
            background: #dc2626;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .card h3 {
            color: #777;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .card p {
            font-size: 28px;
            font-weight: bold;
            color: #e5a000;
        }

        .welcome {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">SKY GARAGE</div>

        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="#">Data Antrean</a>
        <a href="#">Data Pelanggan</a>
        <a href="#">Paket Cuci</a>
        <a href="#">Transaksi</a>
        <a href="#">Laporan</a>
    </aside>

    <main class="main">

        <div class="topbar">
            <h1>Dashboard Admin</h1>

            <form action="{{ route('logout') }}" method="POST" class="logout">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>

        <div class="welcome">
            <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>
            <p>Kelola operasional Sky Garage Cuci Mobil melalui dashboard ini.</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Total Pelanggan</h3>
                <p>0</p>
            </div>

            <div class="card">
                <h3>Total Antrean</h3>
                <p>0</p>
            </div>

            <div class="card">
                <h3>Total Transaksi</h3>
                <p>0</p>
            </div>
        </div>

    </main>

</body>
</html>
