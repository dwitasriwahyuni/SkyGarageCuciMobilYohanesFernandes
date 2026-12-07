FUNCTIONAL SPECIFICATION DOCUMENT
Sistem Informasi Antrean dan Monitoring Cuci Mobil Sky Garage

1. Deskripsi Sistem

Sistem Informasi Sky Garage Cuci Mobil merupakan website yang dikembangkan untuk membantu memperkenalkan usaha, menampilkan katalog paket dan harga, mengelola booking dan antrean kendaraan, mencatat perkembangan pekerjaan, serta mengelola data pelanggan dan transaksi.

Sistem memiliki dua role pengguna internal, yaitu Admin dan Kasir. Pelanggan dapat mengakses website untuk melihat informasi dan mengajukan booking tanpa harus login. Teknisi tidak memiliki akun dan tidak mengakses sistem.

Admin bertanggung jawab mengelola booking, antrean, memantau pekerjaan teknisi secara langsung, memperbarui status kendaraan, mengirim pemberitahuan WhatsApp, dan melihat laporan. Kasir bertanggung jawab mengonfirmasi kedatangan pelanggan serta mencatat pembayaran dan transaksi.



FEAT-01 — Company Profile dan Katalog Paket

Aktor:

Pengunjung website.

Admin.

Input:

Nama usaha.

Deskripsi usaha.

Informasi layanan.

Nama paket.

Deskripsi paket.

Harga paket.

Foto paket.

Lokasi dan tautan Google Maps.

Informasi kontak.

Validasi:

Nama paket wajib diisi.

Harga harus berupa angka dan tidak boleh negatif.

Foto harus menggunakan format yang diizinkan.

Informasi yang ditampilkan harus sesuai dengan data usaha.

Alur Proses:

Pengunjung membuka website Sky Garage.

Sistem menampilkan halaman profil usaha.

Pengunjung membuka halaman katalog paket.

Sistem menampilkan nama paket, deskripsi, foto, dan harga.

Pengunjung dapat melihat informasi kontak dan lokasi melalui Google Maps.

Admin dapat menambah, mengubah, dan menghapus informasi paket melalui dashboard.

Kriteria Selesai:

Profil usaha dapat ditampilkan.

Katalog paket dan harga dapat dilihat pengunjung.

Lokasi usaha dapat dibuka melalui Google Maps.

Admin dapat mengelola informasi dan paket layanan.



FEAT-02 — Autentikasi dan Multi-Role

Aktor:

Admin

Kasir.

Input:

Username atau email.

Password.

Role pengguna.

Validasi:

Username atau email wajib diisi.

Password wajib diisi.

Akun harus terdaftar.

Hak akses harus sesuai dengan role pengguna.

Alur Proses:

Admin atau Kasir membuka halaman login.

Pengguna memasukkan username/email dan password.

Sistem memvalidasi data login.

Jika benar, sistem mengarahkan pengguna ke dashboard sesuai role.

Jika salah, sistem menampilkan pesan kesalahan.

Pengguna dapat keluar melalui fitur logout.

Hak Akses:

Admin:

Mengelola booking dan konfirmasi booking.

Mengelola antrean kendaraan.

Memperbarui status pekerjaan.

Mengelola data pelanggan, kendaraan, dan paket.

Mengirim pemberitahuan melalui WhatsApp.

Melihat dashboard dan laporan pendapatan.

Kasir:

Melihat data booking yang diperlukan untuk pelayanan.

Mengonfirmasi kedatangan pelanggan.

Melihat informasi layanan dan total pembayaran.

Mencatat pembayaran dan transaksi.

Melihat riwayat transaksi sesuai hak akses.

Teknisi tidak memiliki akun login dan tidak dapat mengakses dashboard.

Kriteria Selesai:

Admin dan Kasir dapat login.

Sistem membedakan hak akses kedua role.

Kasir tidak dapat mengakses fitur khusus Admin.

Pengguna dapat logout dengan baik.



FEAT-03 — Manajemen Data Pelanggan dan Kendaraan

Aktor:

Admin.

Kasir.

Input:

Nama pelanggan.

Nomor WhatsApp.

Alamat (opsional).

Nomor polisi kendaraan.

Merek atau jenis kendaraan.

Foto kendaraan (opsional).

Validasi:

Nama pelanggan wajib diisi.

Nomor WhatsApp wajib diisi dan harus sesuai format.

Nomor polisi wajib diisi.

Data kendaraan harus terhubung dengan pelanggan.

Foto harus menggunakan format yang diizinkan.

Data yang diperlukan tidak boleh kosong.

Alur Proses:

Admin membuka menu data pelanggan.

Admin menambahkan data pelanggan.

Admin menambahkan data kendaraan milik pelanggan.

Sistem memvalidasi data.

Jika valid, sistem menyimpan data ke database.

Pengguna yang memiliki hak akses dapat melihat dan mencari data.

Admin dapat mengubah atau menghapus data sesuai ketentuan sistem.

Kriteria Selesai:

Data pelanggan dapat ditambah, dilihat, diubah, dan dihapus.

Data kendaraan dapat dikelola.

Data kendaraan terhubung dengan pelanggan.

Pencarian data dapat digunakan.

Validasi Form Request berjalan.

Upload foto dapat dilakukan.



FEAT-04 — Manajemen Paket Layanan

Aktor:

Admin.

Input:

Nama paket.

Deskripsi paket.

Harga.

Estimasi durasi (jika ditetapkan).

Foto paket.

Status paket aktif atau tidak aktif.

Validasi:

Nama paket wajib diisi.

Harga harus berupa angka dan tidak boleh negatif.

Foto harus menggunakan format yang diizinkan.

Paket yang sudah digunakan dalam transaksi tidak boleh dihapus jika penghapusan tersebut merusak riwayat transaksi.

Alur Proses:

Admin membuka menu paket layanan.

Admin memilih tambah paket.

Admin mengisi informasi paket.

Sistem memvalidasi data menggunakan Form Request.

Jika valid, sistem menyimpan paket.

Admin dapat mengubah informasi, mencari, dan menonaktifkan paket.

Paket aktif ditampilkan pada katalog website.

Kriteria Selesai:

Admin dapat melakukan CRUD paket.

Data harga dan deskripsi tersimpan.

Foto paket dapat diunggah.

Pencarian paket berjalan.

Paket aktif ditampilkan pada katalog website.



FEAT-05 — Booking dan Konfirmasi Admin

Aktor:

Pelanggan.

Admin.

Input:

Nama pelanggan.

Nomor WhatsApp.

Data kendaraan.

Paket layanan.

Tanggal booking.

Waktu kedatangan yang diminta.

Catatan tambahan (opsional).

Validasi:

Nama pelanggan wajib diisi.

Nomor WhatsApp harus sesuai format.

Data kendaraan wajib tersedia.

Paket layanan harus aktif.

Booking hanya berlaku untuk hari yang sama.

Satu pelanggan hanya dapat memiliki satu booking dalam satu hari.

Waktu yang diminta harus diperiksa ketersediaannya oleh Admin.

Alur Proses:

Pelanggan membuka halaman booking.

Pelanggan mengisi data diri dan kendaraan.

Pelanggan memilih paket layanan dan waktu kedatangan.

Sistem memvalidasi data booking.

Jika valid, sistem menyimpan booking dengan status Menunggu Konfirmasi.

Admin membuka daftar permintaan booking.

Admin memeriksa ketersediaan waktu dan antrean.

Jika waktu tersedia, Admin mengonfirmasi booking.

Jika waktu tidak tersedia, Admin menawarkan waktu alternatif.

Pelanggan memberikan persetujuan terhadap waktu alternatif.

Jika pelanggan setuju, Admin mengonfirmasi booking.

Jika pelanggan tidak menyetujui waktu alternatif, booking tidak dikonfirmasi.

Booking yang telah dikonfirmasi masuk ke daftar antrean.

Kriteria Selesai:

Pelanggan dapat mengajukan booking melalui website.

Booking tersimpan dengan status Menunggu Konfirmasi.

Admin dapat memeriksa dan mengonfirmasi booking.

Waktu alternatif memerlukan persetujuan pelanggan.

Sistem membatasi booking sesuai aturan satu booking per pelanggan per hari.

Booking hanya berlaku untuk hari yang sama.



FEAT-06 — Manajemen Antrean dan Status Pekerjaan

Aktor:

Admin.

Kasir.

Teknisi (tidak login dan tidak mengakses sistem).

Input:

Data booking.

Data kendaraan.

Waktu kedatangan.

Status pekerjaan.

Catatan pekerjaan (opsional).

Status Pekerjaan:

Menunggu Konfirmasi.

Dikonfirmasi.

Dalam Antrean.

Proses Cuci.

Pengeringan/Finishing.

Selesai.

Sudah Diambil.

Dibatalkan.

Validasi:

Status pekerjaan harus sesuai urutan proses.

Status hanya dapat diperbarui oleh pengguna yang memiliki hak akses.

Booking yang dibatalkan tidak dapat dilanjutkan.

Status Selesai hanya diberikan setelah pekerjaan selesai.

Status Sudah Diambil diberikan setelah pembayaran dan penyerahan kendaraan selesai.

Alur Proses:

Admin membuka dashboard antrean.

Sistem menampilkan daftar booking yang telah dikonfirmasi.

Saat pelanggan datang, Kasir mengonfirmasi kedatangan pelanggan.

Kendaraan masuk ke daftar antrean.

Admin memantau kegiatan teknisi secara langsung seperti proses operasional yang sudah berjalan.

Admin memperbarui status kendaraan berdasarkan kondisi pekerjaan sebenarnya.

Tim 1 melakukan proses pencucian kendaraan dengan estimasi sekitar 20 menit.

Setelah proses pencucian selesai, kendaraan dilanjutkan ke Tim 2.

Tim 2 melakukan pengeringan dan finishing dengan estimasi sekitar 30 menit.

Kedua tim dapat mengerjakan kendaraan yang berbeda secara bersamaan.

Setelah seluruh proses selesai, Admin memperbarui status menjadi Selesai.

Setelah kendaraan diambil dan pembayaran diselesaikan, Kasir memperbarui status menjadi Sudah Diambil sesuai hak akses.

Kriteria Selesai:

Admin dapat melihat daftar antrean.

Kasir dapat mengonfirmasi kedatangan pelanggan.

Admin dapat memperbarui status pekerjaan.

Sistem mencatat perubahan status.

Pembagian proses Tim 1 dan Tim 2 dapat dipantau melalui status kendaraan.

Dua tim dapat mengerjakan kendaraan yang berbeda secara bersamaan.

Teknisi tidak perlu login.

Status Selesai berbeda dengan Sudah Diambil.

Tidak ada halaman pantau status khusus pelanggan.



FEAT-07 — Notifikasi WhatsApp 1-Klik

Aktor:

Admin.

Pelanggan sebagai penerima pesan.

Input:

Nomor WhatsApp pelanggan.

Nama pelanggan.

Informasi kendaraan.

Informasi bahwa kendaraan telah selesai.

Pesan pemberitahuan.

Validasi:

Nomor WhatsApp harus tersedia dan sesuai format.

Kendaraan harus berstatus Selesai sebelum pemberitahuan selesai disiapkan.

Isi pesan harus sesuai dengan data pelanggan dan kendaraan.

Alur Proses:

Admin membuka data kendaraan yang berstatus Selesai.

Admin memilih tombol WhatsApp.

Sistem menyiapkan pesan pemberitahuan.

Sistem membuka WhatsApp melalui tautan wa.me.

Admin memeriksa nomor tujuan dan isi pesan.

Admin menekan tombol Kirim secara manual.

Admin kembali ke sistem.

Kriteria Selesai:

Tombol WhatsApp dapat digunakan.

Nomor tujuan dan isi pesan sesuai dengan data pelanggan.

Pesan dapat disiapkan melalui tautan WhatsApp.

Pengiriman dilakukan secara manual oleh Admin.

Sistem tidak menganggap pesan terkirim hanya karena WhatsApp terbuka.

WhatsApp Gateway/API otomatis tidak termasuk dalam MVP.



FEAT-08 — Pencatatan Transaksi dan Pembayaran

Aktor:

Kasir.

Admin..

Input:

Data pelanggan.

Data kendaraan.

Data booking.

Paket layanan.

Harga layanan.

Tanggal transaksi.

Metode pembayaran.

Jumlah pembayaran.

Validasi:

Data booking atau kendaraan harus tersedia.

Paket dan harga harus valid.

Jumlah pembayaran harus sesuai dengan total transaksi.

Transaksi yang sama tidak boleh dicatat dua kali.

Status kendaraan harus sesuai dengan proses penyerahan.

Metode pembayaran wajib dipilih.

Alur Proses:

Pelanggan datang untuk mengambil kendaraan.

Kasir membuka data booking atau kendaraan.

Kasir memeriksa paket layanan yang digunakan.

Sistem menampilkan total pembayaran berdasarkan harga layanan.

Kasir memilih metode pembayaran.

Kasir mencatat pembayaran.

Sistem menyimpan data transaksi.

Setelah pembayaran dan penyerahan kendaraan selesai, Kasir memperbarui status menjadi Sudah Diambil.

Sistem menyimpan riwayat transaksi pelanggan.

Kriteria Selesai:

Kasir dapat mencatat pembayaran.

Sistem menghitung total transaksi berdasarkan layanan yang dipilih.

Data transaksi tersimpan dengan benar.

Metode pembayaran tercatat.

Riwayat transaksi dapat dilihat oleh Admin.

Transaksi tidak tercatat ganda.

Sistem hanya menyediakan pencatatan transaksi sederhana, bukan POS kasir lengkap.



FEAT-09 — Dashboard dan Laporan

Aktor:

Admin.

Kasir sesuai hak akses.

Input:

Data booking.

Data antrean.

Data transaksi.

Rentang tanggal laporan.

Validasi:

Tanggal laporan harus valid.

Data laporan diambil dari transaksi yang tersimpan.

Hak akses pengguna harus diperiksa.

Alur Proses:

Admin membuka dashboard.

Sistem mengambil data booking, antrean, dan transaksi.

Sistem menampilkan jumlah booking.

Sistem menampilkan jumlah kendaraan berdasarkan status pekerjaan.

Sistem menampilkan jumlah transaksi dan total pendapatan.

Admin memilih periode laporan.

Sistem menampilkan rekap transaksi berdasarkan periode yang dipilih.

Kasir hanya dapat melihat informasi yang diperlukan sesuai hak akses.

Kriteria Selesai:

Dashboard menampilkan data aktual.

Admin dapat melihat ringkasan booking dan antrean.

Admin dapat melihat jumlah transaksi dan pendapatan.

Laporan dapat difilter berdasarkan tanggal.

Data laporan sesuai dengan transaksi yang tersimpan.



FEAT-10 — REST API dan Autentikasi API

Aktor:

Frontend website.

Admin atau Kasir yang memiliki akses.

Input:

Permintaan data booking.

Token autentikasi untuk endpoint yang dilindungi.

Parameter pencarian atau filter jika tersedia.

Validasi:

Format permintaan harus sesuai.

Token harus valid untuk endpoint terlindungi.

Data yang diminta harus tersedia.

Hak akses pengguna harus diperiksa.

Alur Proses:

Frontend mengirim permintaan ke endpoint API.

Sistem memeriksa token autentikasi jika endpoint membutuhkan login.

Sistem memvalidasi permintaan.

Sistem mengambil data dari database.

Sistem mengirimkan respons dalam format JSON.

Contoh Endpoint MVP:

GET /api/v1/bookings — mengambil daftar booking.

GET /api/v1/bookings/{id} — mengambil detail booking.

Endpoint yang memerlukan autentikasi dilindungi menggunakan Laravel Sanctum.

Kriteria Selesai:

Minimal satu endpoint REST API dapat digunakan.

Respons API menggunakan format JSON.

Endpoint terlindungi memeriksa token Sanctum.

Hak akses API berjalan sesuai role.

Endpoint berhasil diuji.



FEAT-11 — QA dan Deployment Staging

Aktor:

Tim pengembang.

Penguji.

Input:

Skenario pengujian.

Data pengujian.

Hasil aktual pengujian.

Catatan kesalahan.

Validasi:

Setiap fitur utama memiliki skenario pengujian.

Hasil aktual dicatat berdasarkan pengujian yang benar-benar dilakukan.

Kesalahan yang ditemukan harus dicatat dan diperbaiki.

Alur Proses:

Tim menyusun skenario pengujian.

Penguji menjalankan setiap skenario.

Penguji membandingkan hasil aktual dengan hasil yang diharapkan.

Jika ditemukan kesalahan, tim melakukan perbaikan.

Pengujian diulang.

Setelah fitur berjalan sesuai kebutuhan, sistem dipasang pada lingkungan staging.

Tim melakukan pemeriksaan akhir.

Kriteria Selesai:

Fitur utama telah diuji.

Hasil pengujian terdokumentasi.

Kesalahan penting telah diperbaiki.

Website dapat diakses pada lingkungan staging.

Fitur utama dapat berjalan di lingkungan staging.



2. Aturan Bisnis Umum

1. Pelanggan hanya dapat melakukan booking untuk hari yang sama.

2. Satu pelanggan hanya dapat memiliki satu booking dalam satu hari.

3. Booking harus menunggu konfirmasi Admin.

4. Jika waktu yang diminta tidak tersedia, Admin menawarkan waktu alternatif dan menunggu persetujuan pelanggan.

5. Booking hanya dapat dibatalkan sebelum proses pekerjaan dimulai.

6. Admin tetap memantau teknisi secara langsung dan memperbarui status pekerjaan melalui sistem.

7. Teknisi tidak memiliki akun login dan tidak menggunakan website.

8. Tim 1 bertanggung jawab melakukan pencucian kendaraan.

9. Tim 2 bertanggung jawab melakukan pengeringan dan finishing.

10. Status Selesai berarti pekerjaan telah selesai dan kendaraan siap diambil.

11. Status Sudah Diambil berarti kendaraan telah diserahkan kepada pelanggan dan pembayaran telah diselesaikan.

12. Notifikasi WhatsApp MVP menggunakan tautan wa.me dan dikirim secara manual oleh Admin.

13. Kasir bertanggung jawab mencatat pembayaran dan transaksi.

14. Data transaksi harus tersimpan dan tidak boleh tercatat dua kali.

3. Batasan Sistem

Sistem ini merupakan MVP yang berfokus pada promosi usaha, pengelolaan booking dan antrean, pencatatan perkembangan pekerjaan, serta pencatatan transaksi pelanggan.

Sistem tidak menggantikan pemantauan langsung oleh Admin. Teknisi tidak memiliki akun login. Pelanggan tidak memiliki halaman khusus untuk memantau status kendaraan. Pemberitahuan WhatsApp dilakukan secara manual melalui tautan wa.me, bukan melalui WhatsApp Gateway otomatis.

Sistem juga tidak mencakup aplikasi mobile, pembayaran online, booking hari berikutnya, maupun POS kasir lengkap.



