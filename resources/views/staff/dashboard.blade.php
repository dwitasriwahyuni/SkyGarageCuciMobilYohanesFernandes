<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir - Sky Garage</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            color: #263238;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #172b4d;
            color: white;
            padding: 25px 20px;
        }

        .sidebar h2 {
            margin-bottom: 35px;
            color: #f5b942;
        }

        .sidebar a {
            display: block;
            padding: 13px;
            margin-bottom: 10px;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #304c75;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 26px;
        }

        .logout button {
            background: #d94343;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 6px;
            cursor: pointer;
        }

        .welcome {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin-bottom: 10px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            border-left: 5px solid #f5b942;
        }

        .card h3 {
            margin-bottom: 12px;
        }

        .card p {
            color: #687585;
        }

        @media(max-width: 700px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <h2>SKY GARAGE</h2>

        <a href="{{ route('staff.dashboard') }}" class="active">
            Dashboard
        </a>

        <a href="#antrean">Antrean Cuci</a>
        <a href="#pelanggan">Data Pelanggan</a>
        <a href="#transaksi">Transaksi</a>
    </aside>

    <main class="main">

        <header class="header">
            <h1>Dashboard Kasir</h1>

            <form class="logout"
                  action="{{ route('logout') }}"
                  method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </header>

        <section class="welcome">
            <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>
            <p>Anda login sebagai Kasir Sky Garage.</p>
        </section>

        <section class="cards">
            <div class="card" id="antrean">
                <h3>Antrean Cuci</h3>
                <p>Menu pengelolaan antrean pelanggan.</p>
            </div>

            <div class="card" id="pelanggan">
                <h3>Data Pelanggan</h3>
                <p>Menu pengelolaan data pelanggan.</p>
            </div>

            <div class="card" id="transaksi">
                <h3>Transaksi</h3>
                <p>Menu pencatatan pembayaran pelanggan.</p>
            </div>
        </section>

    </main>

</body>
</html>
