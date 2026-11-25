Perbaikan Header AdminLTE

Tujuan

Memperbaiki tampilan header admin dan mengatasi peringatan variabel "$username" yang belum didefinisikan.

File yang Diubah

- "application/views/templates/header.php"

Perubahan yang Dilakukan

1. Memperbaiki inisialisasi session dan variabel username admin.
2. Memperbaiki penggunaan "htmlspecialchars()" untuk menampilkan username.
3. Menyesuaikan URL aset CSS AdminLTE.
4. Memperbaiki tampilan informasi akun dan tombol logout.

Hasil Pengujian

Pengujian dilakukan dengan membuka halaman admin melalui browser untuk memeriksa tampilan header, nama admin, dan peringatan PHP.

Status: Isi hasil pengujian berdasarkan kondisi aplikasi yang sebenarnya setelah kode diperbaiki.

Kesimpulan

Perbaikan dilakukan agar header admin lebih rapi dan informasi akun ditampilkan dengan aman.

README – Perubahan Fitur Pembayaran

1. Deskripsi

Pada tahap ini dilakukan perubahan dan penyesuaian pada fitur pembayaran dalam sistem informasi rental mobil. Perubahan dilakukan agar proses pengelolaan bukti pembayaran dan verifikasi oleh admin dapat berjalan dengan lebih terstruktur.

2. File yang Diubah

- "application/views/admin/verifikasi_bayar_view.php"
- "application/controllers/Verifikasi_bayar_controller.php"
- "application/models/Verifikasi_bayar_model.php"

3. Perubahan yang Dilakukan

1. Menyesuaikan tampilan halaman verifikasi pembayaran.
2. Menampilkan informasi kode pembayaran, kode transaksi, nominal, waktu pembayaran, bukti transfer, dan status pembayaran.
3. Menambahkan atau menyesuaikan tombol Terima dan Tolak untuk admin.
4. Menyesuaikan proses pengiriman keputusan verifikasi dari halaman ke controller.
5. Menyesuaikan model untuk memproses perubahan status pembayaran dan transaksi pada database.

4. Hasil Pengujian

Pengujian dilakukan dengan memeriksa tampilan daftar pembayaran, membuka bukti transfer, dan mencoba fungsi penerimaan serta penolakan pembayaran oleh admin.

- Bukti transfer berhasil dibuka.
- Fungsi tombol Terima dan Tolak masih perlu dipastikan berjalan sesuai dengan status yang tersimpan di database.

5. Kesimpulan

Perubahan ini dilakukan untuk mendukung pengelolaan pembayaran pada sistem rental mobil. Fitur menampilkan data pembayaran dan bukti transfer telah disesuaikan. Proses verifikasi pembayaran perlu diuji kembali agar perubahan status pembayaran dan transaksi tersimpan dengan benar di database.