PRODUCT REQUIREMENTS DOCUMENT 
Sistem Informasi Antrean dan Monitoring Cuci Mobil Sky Garage

1. Latar Belakang

Sky Garage Cuci Mobil merupakan usaha jasa pencucian mobil yang baru berjalan sekitar 3–4 bulan. Sebagai usaha yang masih berkembang, Sky Garage membutuhkan media informasi untuk memperkenalkan usaha, layanan, paket, harga, dan lokasi kepada masyarakat.

Dalam kegiatan operasionalnya, pelanggan melakukan booking dan Admin mengelola antrean serta memantau kegiatan teknisi secara langsung. Namun, perkembangan proses pencucian kendaraan perlu dicatat secara digital. Selain itu, pencatatan data pelanggan dan transaksi masih menggunakan Excel.

Oleh karena itu, dikembangkan Sistem Informasi Sky Garage Cuci Mobil berbasis website untuk membantu promosi usaha dan membuat pengelolaan operasional lebih terstruktur.

2. Masalah Aktual

Informasi profil usaha, paket layanan, harga, dan lokasi belum tersedia dalam satu media informasi.

Pengelolaan booking dan antrean pelanggan masih membutuhkan koordinasi Admin.

Admin sudah memantau kegiatan teknisi secara langsung, tetapi perkembangan pekerjaan kendaraan perlu dicatat dalam sistem.

Pemberitahuan kepada pelanggan ketika kendaraan selesai dicuci perlu dilakukan melalui WhatsApp.

Pencatatan data pelanggan dan transaksi masih menggunakan Excel sehingga pengelolaannya belum terpusat dalam satu sistem.

3. Tujuan 

Memperkenalkan Sky Garage melalui website yang menyediakan informasi usaha, paket, harga, dan lokasi.

Mempermudah pelanggan mengajukan booking pencucian mobil.

Membantu Admin mengelola antrean dan mencatat perkembangan pekerjaan kendaraan.

Mempermudah Admin mengirim pemberitahuan kepada pelanggan melalui WhatsApp.

Mengelola data pelanggan, kendaraan, dan transaksi secara digital.

Menyediakan dashboard rekap untuk membantu pemilik melihat aktivitas operasional dan pendapatan.

4. Daftar Fitur MVP

A. Company Profile dan Katalog

Menampilkan profil dan informasi Sky Garage.

Menampilkan katalog paket layanan beserta harga.

Menampilkan lokasi usaha melalui Google Maps.

Menampilkan informasi kontak.

B. Sistem Booking dan Antrean Digital

Pelanggan dapat mengajukan booking untuk hari yang sama.

Pelanggan memilih paket dan waktu kedatangan yang diinginkan.

Admin memeriksa ketersediaan waktu dan mengonfirmasi booking.

Admin dapat menawarkan waktu alternatif jika waktu yang diminta tidak tersedia.

Admin mengelola antrean dan memperbarui status pekerjaan kendaraan berdasarkan pemantauan langsung.

Admin mengirim pemberitahuan kendaraan selesai melalui WhatsApp.

C. Pencatatan Transaksi dan Pelanggan

Mengelola data pelanggan.

Mengelola data kendaraan.

Mengelola data paket layanan.

Mencatat pembayaran dan transaksi.

Menyimpan riwayat transaksi.

Menampilkan dashboard rekap dan laporan.

D. Standar Teknis

Autentikasi login dengan dua role, yaitu Admin dan Kasir..

CRUD untuk 2–3 master data yang saling berelasi.

Validasi menggunakan Form Request.

Fitur pencarian dan upload foto.

Minimal satu modul logika operasional atau interaksi.

Dashboard rekap.

Minimal satu endpoint REST API menggunakan Laravel Sanctum.

QA dan deployment ke staging.

5. Di Luar Cakupan (Out of Scope)

WhatsApp Gateway/API untuk pengiriman pesan otomatis.

Aplikasi mobile Android atau iOS.

Akun login khusus teknisi.

Sistem kasir atau POS lengkap.

Pembayaran online.

Booking untuk hari berikutnya.

Sinkronisasi otomatis dengan Excel.

Halaman pantau status khusus pelanggan.



