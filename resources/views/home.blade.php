
@extends('layouts.app')

@section('title', 'SKY Garage | Cuci Mobil & Detailing')

@section('content')

<header class="top">
    <div class="wrap nav">
        <a class="brand" href="#home">
            <img src="{{ asset('images/logonya.png') }}" alt="Logo Sky Garage">
            <span>SKY <b>GARAGE</b></span>
        </a>

        <button class="hamb" id="hamb" type="button">☰</button>

        <nav id="nav">
            <a href="#home">Beranda</a>
            <a href="#about">Tentang</a>
            <a href="#services">Layanan & Harga</a>
            <a href="#gallery">Galeri</a>
            <a href="#location">Lokasi</a>
            <a class="btn small" href="#booking">Ajukan Booking</a>
        </nav>
    </div>
</header>

<main>

    <!-- HERO -->
    <section class="hero" id="home">
        <div class="wrap hero-grid">
            <div>
                <span class="eyebrow">CAR WASH • CAR DETAILING</span>

                <h1>Your Car Deserves <em>The Best Care.</em></h1>

                <p>
                    SKY Garage menyediakan layanan pencucian dan
                    perawatan kendaraan, mulai dari perawatan ringan
                    hingga detailing.
                </p>

                <div class="actions">
                    <a class="btn" href="#services">Lihat layanan</a>
                    <a class="btn ghost" href="#booking">Ajukan booking</a>
                </div>

                <p class="muted hero-loc">
                    📍 Jl. Flores, Nanganesa, Kec. Ndona,
                    Kabupaten Ende, Nusa Tenggara Timur
                </p>
            </div>

            <div class="hero-pic">
                <img src="{{ asset('images/BackgHome.jpg') }}"
                     alt="Kendaraan untuk perawatan di Sky Garage">
            </div>
        </div>
    </section>

    <!-- TENTANG -->
    <section class="section" id="about">
        <div class="wrap two">

            <div class="photo">
                <img src="{{ asset('images/gambar mobil.png') }}"
                     alt="Ilustrasi kendaraan">
            </div>

            <div>
                <span class="eyebrow">TENTANG SKY GARAGE</span>

                <h2>Lebih dari sekadar cuci mobil.</h2>

                <p>
                    Sky Garage merupakan usaha jasa pencucian mobil
                    yang telah berjalan sekitar 3–4 bulan dan sedang
                    mengembangkan layanan serta pengelolaan operasionalnya.
                </p>

                <p>
                    Website ini menjadi pusat informasi profil usaha,
                    pilihan layanan, harga, kontak, dan lokasi.
                    Pelanggan juga dapat mengajukan booking untuk hari
                    yang sama.
                </p>

                <ul class="checks">
                    <li>Informasi layanan dan harga</li>
                    <li>Pengajuan booking online hari yang sama</li>
                    <li>Konfirmasi jadwal oleh Admin</li>
                    <li>Lokasi dan kontak usaha</li>
                </ul>
            </div>

        </div>
    </section>

    <!-- LAYANAN -->
    <section class="section soft" id="services">
        <div class="wrap">

            <div class="heading">
                <span class="eyebrow">KATALOG LAYANAN</span>
                <h2>Pilih perawatan kendaraan</h2>
            </div>

            <h3 class="category">Layanan Perawatan Ringan</h3>

            <div class="cards three">

                <article class="service">
                    <span class="service-icon"></span>
                    <h3>Basic Clean</h3>
                    <strong>Rp50.000</strong>
                    <p>Cuci salju, vacuum interior, dan semir ban.</p>

                    <button class="select-service" type="button"
                            data-service="Basic Clean">
                        Pilih layanan
                    </button>
                </article>

                <article class="service">
                    <span class="service-icon"></span>
                    <h3>Wash &amp; Wax</h3>
                    <strong>Rp75.000</strong>
                    <p>
                        Basic Clean dengan tambahan finishing Wax Spray
                        untuk body. Bertujuan memberi perlindungan
                        tambahan terhadap hujan dan debu serta
                        meningkatkan kilap body.
                    </p>

                    <button class="select-service" type="button"
                            data-service="Wash & Wax">
                        Pilih layanan
                    </button>
                </article>

                <article class="service">
                    <span class="service-icon"></span>
                    <h3>Signature Clean</h3>
                    <strong>Rp150.000</strong>
                    <p>
                        Basic Clean dengan tambahan penghilang jamur
                        ringan pada body, wax pasta untuk perlindungan
                        dan daya kilap, serta semir ban premium.
                    </p>

                    <button class="select-service" type="button"
                            data-service="Signature Clean">
                        Pilih layanan
                    </button>
                </article>

            </div>

            <h3 class="category detailing-title">
                Layanan Detailing
            </h3>

            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama layanan</th>
                            <th>Harga</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $detailings = [
                                ['Detailing Mesin', 'Rp200.000'],
                                ['Detailing Plafon', 'Rp350.000'],
                                ['Detailing Karpet Dasar', 'Rp350.000'],
                                ['Full Detailing Interior', 'Rp800.000'],
                                ['Poles Jamur Kaca Depan', 'Rp200.000'],
                                ['Poles Jamur Kaca Seluruh', 'Rp400.000'],
                                ['Restorasi Headlamp', 'Rp200.000'],
                                ['Poles Body', 'Mulai Rp1.500.000'],
                            ];
                        @endphp

                        @foreach ($detailings as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item[0] }}</td>
                                <td>{{ $item[1] }}</td>
                                <td>
                                    <button class="select-service" type="button"
                                            data-service="{{ $item[0] }}">
                                        Pilih
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="note">
                *Harga Poles Body mulai dari Rp1.500.000.
                Konfirmasi kebutuhan dan harga akhir kepada Admin.
            </p>

        </div>
    </section>

    <!-- GALERI -->
    <section class="section" id="gallery">
        <div class="wrap">

            <div class="heading">
                <span class="eyebrow">DOKUMENTASI</span>
                <h2>Galeri Sky Garage</h2>
            </div>

            <div class="gallery" id="gallery-grid"></div>

        </div>
    </section>

    <!-- BOOKING -->
    <section class="section booking-bg" id="booking">
        <div class="wrap booking-grid">

            <div>
                <span class="eyebrow">BOOKING HARI YANG SAMA</span>

                <h2>Ajukan waktu kedatangan Anda.</h2>

                <p>
                    Booking akan berstatus <b>Menunggu Konfirmasi</b>.
                    Admin memeriksa ketersediaan antrean dan
                    mengonfirmasi jadwal. Jika waktu tidak tersedia,
                    Admin akan menawarkan waktu alternatif untuk
                    disetujui pelanggan.
                </p>

                <div class="notice">
                    <b>Ketentuan booking</b>
                    <ul>
                        <li>Hanya untuk tanggal hari ini.</li>
                        <li>Satu pelanggan maksimal satu booking per hari.</li>
                        <li>Waktu pilihan belum dianggap terkonfirmasi.</li>
                        <li>Tidak tersedia booking untuk hari berikutnya.</li>
                    </ul>
                </div>
            </div>

            <form class="form" id="booking-form">

                <h3>Formulir pengajuan booking</h3>

                <label>
                    Nama pelanggan
                    <input id="b-name" required>
                </label>

                <label>
                    Nomor WhatsApp pelanggan
                    <input id="b-wa" type="tel" required>
                </label>

                <label>
                    Nomor polisi kendaraan
                    <input id="b-plate" required>
                </label>

                <label>
                    Merek / jenis kendaraan
                    <input id="b-car" required>
                </label>

                <label>
                    Paket / layanan
                    <select id="b-service" required>
                        <option value="">Pilih layanan</option>
                        <option>Basic Clean</option>
                        <option>Wash & Wax</option>
                        <option>Signature Clean</option>
                        <option>Detailing Mesin</option>
                        <option>Detailing Plafon</option>
                        <option>Detailing Karpet Dasar</option>
                        <option>Full Detailing Interior</option>
                        <option>Poles Jamur Kaca Depan</option>
                        <option>Poles Jamur Kaca Seluruh</option>
                        <option>Restorasi Headlamp</option>
                        <option>Poles Body</option>
                    </select>
                </label>

                <label>
                    Tanggal booking
                    <input id="b-date" type="date" required>
                </label>

                <label>
                    Waktu kedatangan yang diminta
                    <select id="b-time" required>
                        <option value="">Pilih waktu</option>
                        <option>08:00</option>
                        <option>09:00</option>
                        <option>10:00</option>
                        <option>11:00</option>
                        <option>12:00</option>
                        <option>13:00</option>
                        <option>14:00</option>
                        <option>15:00</option>
                        <option>16:00</option>
                    </select>
                </label>

                <label>
                    Catatan tambahan (opsional)
                    <textarea id="b-note" rows="3"></textarea>
                </label>

                <button class="btn full" type="submit">
                    Kirim pengajuan booking
                </button>

                <p id="booking-feedback"
                   class="feedback" role="status"></p>

            </form>
        </div>
    </section>

    <!-- LOKASI DAN KONTAK -->
    <section class="section" id="location">
        <div class="wrap">

            <div class="heading">
                <span class="eyebrow">KONTAK & LOKASI</span>
                <h2>Temukan Sky Garage</h2>
            </div>

            <div class="contact-grid">

                <div class="contact">
                    <h3>Alamat</h3>
                    <p id="address">
                        Jl. Flores, Nanganesa, Kec. Ndona,
                        Kabupaten Ende, Nusa Tenggara Timur
                    </p>
                </div>

                <div class="contact">
                    <h3>WhatsApp</h3>
                    <p id="phone">Memuat nomor WhatsApp...</p>
                    <a id="wa-contact" href="#">Hubungi Admin</a>
                </div>

                <div class="contact">
                    <h3>Jam operasional</h3>
                    <p id="hours">Memuat jam operasional...</p>
                </div>

            </div>

            <div class="map">
                <iframe id="map-frame"
                        title="Peta Sky Garage"
                        loading="lazy">
                </iframe>
            </div>

        </div>
    </section>

</main>

<!-- FOOTER -->
<footer>
    <div class="wrap footer">

        <div>
            <b>SKY GARAGE</b>
            <p>Your Car Deserves The Best Care.</p>
        </div>

        <div>
            <a href="#home">Beranda</a>
            <a href="#services">Layanan</a>
            <a href="#booking">Booking</a>
        </div>

        <small>
            © <span id="year"></span> SKY Garage.
            Informasi usaha dilengkapi berdasarkan data yang tersedia.
        </small>

    </div>
</footer>

<!-- LOGIN STAF -->
<div class="login-staf-area">
    <a href="{{ route('login') }}" class="btn-login">
        Login Staf
    </a>
</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/config.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
@endpush