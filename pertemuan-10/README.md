A.3. Menyiapkan Dokumentasi dan Git

1. Tujuan

Tahap ini bertujuan menyiapkan dokumentasi dan repositori Git untuk pengembangan aplikasi pada Pertemuan 10 (P10). Dokumentasi digunakan untuk mencatat kondisi awal aplikasi P9, tahapan pengembangan P10, perubahan kode, hasil pengujian, serta kendala dan perbaikan yang dilakukan.

2. Dokumentasi Pekerjaan

Dokumentasi yang disiapkan meliputi:

1. Identitas mahasiswa.
2. Artefak dan kondisi awal aplikasi P9.
3. Hasil pemeriksaan fitur-fitur P9.
4. Tahapan pengembangan P10.
5. Daftar berkas yang ditambahkan atau diubah.
6. Perubahan struktur basis data.
7. Hasil pengujian setiap tahap.
8. Kendala, proses debugging, dan perbaikan yang dilakukan.

3. Pengujian dan Pengelolaan Git

Setiap tahap P10 yang melibatkan pengkodean dilakukan pengujian terlebih dahulu untuk memastikan perubahan berjalan sesuai kebutuhan dan tidak mengganggu fitur yang sudah tersedia pada P9.

Setelah pengujian selesai, langkah yang dilakukan adalah:

1. Memperbarui dokumentasi pada "pertemuan-10/README.md".
2. Menyalin seluruh isi workspace "dpwl-nim/" ke folder arsip "dpwl-nim-nama/pertemuan-10/" dengan menimpa berkas yang sesuai.
3. Membuka Terminal pada direktori repositori Git.
4. Menjalankan perintah Git secara berurutan.

git add .
git commit -m "Menyiapkan artefak P9 untuk baseline pengembangan P10"
git push

4. Hasil Pekerjaan

Pada tahap ini, dokumentasi P10 disiapkan untuk mencatat seluruh proses pengembangan aplikasi. Perubahan pekerjaan disimpan melalui Git dan dikirimkan ke repositori GitHub agar riwayat pengembangan dapat diperiksa kembali.

Catatan: Hasil pengujian, kendala, dan perbaikan dicatat berdasarkan kondisi aktual aplikasi yang dikerjakan.

B.3. Memverifikasi Perubahan Struktur Basis Data

1. Tujuan

Tahap ini bertujuan untuk memverifikasi perubahan struktur basis data pada tabel "t_sewa", yaitu penambahan nilai "lunas" pada ENUM kolom "status_sewa". Perubahan ini diperlukan untuk mendukung proses pelunasan transaksi pada aplikasi penyewaan kendaraan di P10.

2. Langkah-Langkah Pemeriksaan

Pemeriksaan struktur basis data dilakukan melalui phpMyAdmin dengan langkah berikut:

1. Membuka database aplikasi penyewaan kendaraan di phpMyAdmin.
2. Membuka tabel "t_sewa".
3. Memilih tab Structure (Struktur).
4. Memeriksa kolom "status_sewa".
5. Memastikan nilai ENUM "lunas" sudah tersedia.
6. Memastikan nilai ENUM sebelumnya tetap tersedia.
7. Memastikan perubahan hanya dilakukan pada struktur kolom yang direncanakan.

3. Hasil Pemeriksaan

Nilai ENUM "lunas" telah ditambahkan pada kolom "status_sewa" di tabel "t_sewa". Perubahan ini menjadi dasar untuk menandai transaksi yang sudah menyelesaikan pembayaran.

Pemeriksaan juga dilakukan untuk memastikan nilai ENUM sebelumnya tetap tersedia dan struktur kolom lain tidak ikut berubah.

4. Perubahan Struktur Basis Data

- Nama tabel: "t_sewa"
- Nama kolom: "status_sewa"
- Jenis perubahan: Penambahan nilai ENUM "lunas"
- Tujuan perubahan: Mendukung status transaksi yang sudah lunas pada P10.

5. Kesimpulan

Tahap B.3 dilakukan untuk memastikan penambahan nilai ENUM "lunas" sudah sesuai dengan kebutuhan pengembangan aplikasi. Setelah struktur basis data terverifikasi, pengembangan dapat dilanjutkan ke bagian C, yaitu implementasi Model Pelunasan.

C.5 Implementasi Model Pelunasan

1. Tujuan

Tahap ini bertujuan mengimplementasikan Model Pelunasan pada aplikasi Sistem Informasi Penyewaan Kendaraan. Model digunakan untuk memproses pelunasan transaksi yang sebelumnya telah membayar uang muka (DP) dan telah diverifikasi.

2. Implementasi Model

Model Pelunasan dibuat untuk mengelola proses penyimpanan pelunasan ke basis data. Proses ini harus memastikan bahwa transaksi yang dilunasi memenuhi ketentuan yang telah ditetapkan.

Hal-hal yang diperhatikan dalam implementasi meliputi:

1. Memastikan metode pembayaran yang diperbolehkan hanya "tunai" dan "transfer".
2. Menolak metode pembayaran selain "tunai" dan "transfer".
3. Mencegah transaksi yang sudah memiliki record pelunasan agar tidak dilunasi kembali.
4. Mengubah status transaksi pada tabel "t_sewa" menjadi "lunas" setelah pelunasan berhasil dicatat.
5. Memastikan status kendaraan pada tabel "t_mobil" tidak berubah akibat proses pelunasan.
6. Memastikan kegagalan proses menyebabkan perubahan basis data dibatalkan melalui mekanisme transaksi basis data (rollback).

3. Pengujian Model Pelunasan

Pengujian dilakukan untuk memastikan proses pelunasan berjalan sesuai ketentuan.

No.| Aspek Pengujian| Hasil yang Diharapkan
1| Metode pembayaran "tunai"| Diterima
2| Metode pembayaran "transfer"| Diterima
3| Metode pembayaran selain kedua metode tersebut| Ditolak
4| Transaksi yang sudah memiliki record pelunasan| Tidak dapat dilunasi kembali
5| Pelunasan berhasil dicatat| Status transaksi berubah menjadi "lunas"
6| Status kendaraan| Tidak berubah
7| Proses pelunasan mengalami kegagalan| Perubahan basis data dibatalkan

4. Hasil Pekerjaan

Model Pelunasan disiapkan untuk menangani proses pencatatan pelunasan transaksi dengan memperhatikan validasi metode pembayaran, pencegahan pelunasan berulang, perubahan status transaksi, dan konsistensi basis data.

Catatan: Hasil pengujian aktual dicatat setelah setiap skenario dijalankan pada aplikasi.

5. Kesimpulan

Implementasi Model Pelunasan merupakan dasar untuk proses pelunasan transaksi pada P10. Setelah model selesai dan seluruh pengujian berhasil dilakukan, pengembangan dilanjutkan ke bagian D, yaitu implementasi Controller Pelunasan.

D.7. Memperbarui "pertemuan-10/README.md" dan Git

1. Tujuan

Tahap ini bertujuan mendokumentasikan implementasi Controller Pelunasan pada aplikasi Sistem Informasi Penyewaan Kendaraan. Dokumentasi mencatat method yang ditambahkan, pemeliharaan fungsi pembayaran P9, serta hasil pemeriksaan awal dan kendala yang ditemukan.

2. Perubahan Controller

Pada tahap ini, perubahan Controller Pelunasan yang didokumentasikan meliputi:

1. Method "pelunasanIndex()"
   Digunakan untuk menampilkan halaman daftar transaksi yang dapat diproses pelunasannya.

2. Method "pelunasanDetail()"
   Digunakan untuk menampilkan detail transaksi yang akan dilunasi.

3. Method "prosesPelunasan()"
   Digunakan untuk memproses permintaan pelunasan menggunakan metode HTTP POST dan meneruskan data yang telah diperiksa ke Model Pelunasan.

4. Method "dokumenTransaksi()"
   Digunakan untuk menangani akses dokumen transaksi.

5. Pemeliharaan fungsi pembayaran P9
   Fungsi pembayaran DP dari P9 tetap dipertahankan agar proses pembayaran sebelumnya tidak terganggu.

3. Pemeriksaan Awal Controller

Pemeriksaan awal dilakukan terhadap beberapa aspek berikut:

- Data pelunasan dikirim menggunakan metode POST.
- Kode transaksi diperiksa sebelum diteruskan ke Model.
- Metode pembayaran hanya menerima "tunai" atau "transfer".
- Unggahan bukti transfer hanya diproses apabila metode pembayaran yang dipilih adalah transfer.
- Controller memanggil method pada "application/models/Pembayaran_model.php" dan mengarahkan pengguna ke View yang telah ditentukan.
- Penanganan kesalahan dan pola Post-Redirect-Get (PRG) diterapkan pada proses pelunasan.

Pengujian fungsional secara menyeluruh dilakukan setelah View dan Route selesai diintegrasikan.

4. Hasil Pemeriksaan dan Kendala

Pemeriksaan awal dilakukan untuk memastikan Controller mengikuti alur pelunasan yang direncanakan. Kendala yang ditemukan selama implementasi dicatat dan diperbaiki sebelum melanjutkan ke tahap berikutnya.

Catatan: Sesuaikan bagian ini dengan hasil pemeriksaan dan kendala yang benar-benar ditemukan pada aplikasi.

5. Kesimpulan

Dokumentasi D.7 digunakan untuk mencatat perubahan Controller Pelunasan, pemeliharaan fungsi pembayaran P9, dan hasil pemeriksaan awal. Setelah perubahan diuji, seluruh pekerjaan disimpan ke folder dokumentasi dan repositori Git sesuai ketentuan modul.

6. Perintah Git

Setelah dokumentasi diperbarui dan perubahan disimpan, jalankan perintah berikut melalui Terminal pada direktori repositori Git:

git add .
git commit -m "Menambahkan controller pelunasan dan dokumen transaksi P10"
git push

E.4. Memperbarui "pertemuan-10/README.md" dan Git

1. Tujuan

Tahap ini bertujuan mendokumentasikan penambahan route dan integrasi menu Pelunasan pada aplikasi Sistem Informasi Penyewaan Kendaraan. Route digunakan untuk menghubungkan URL dengan method Controller yang sesuai, sedangkan menu memudahkan admin mengakses fitur pelunasan.

2. Perubahan Route dan Menu

Perubahan yang dilakukan pada tahap ini meliputi:

1. Route daftar pelunasan
   Menambahkan route untuk mengakses halaman daftar transaksi yang akan dilunasi.

2. Route detail pelunasan
   Menambahkan route untuk menampilkan detail transaksi yang dipilih.

3. Route proses pelunasan
   Menambahkan route untuk menjalankan proses pelunasan transaksi.

4. Route dokumen transaksi
   Menambahkan route untuk mengakses dokumen transaksi berdasarkan kode sewa.

5. Integrasi menu Pelunasan
   Menambahkan menu Pelunasan pada sidebar admin agar fitur dapat diakses melalui navigasi aplikasi.

6. Pemeriksaan route dan navigasi
   Memeriksa kesesuaian route dengan method Controller serta memastikan menu mengarah ke halaman yang tepat.

3. Hasil Pemeriksaan

Pemeriksaan dilakukan untuk memastikan route pelunasan dan dokumen transaksi telah ditambahkan sesuai kebutuhan serta menu Pelunasan terintegrasi pada sidebar admin.

Route P9 yang sudah tersedia tetap dipertahankan agar fitur pembayaran DP dan proses sebelumnya tidak terganggu.

4. Kesimpulan

Penambahan route dan integrasi menu merupakan tahap penghubung antara navigasi admin dengan fitur pelunasan. Setelah route dan navigasi diperiksa, pengembangan dilanjutkan ke Bagian F: Membuat View Daftar dan Detail Pelunasan.

5. Perintah Git

Setelah perubahan selesai diperiksa dan dokumentasi diperbarui, jalankan perintah berikut pada Terminal di direktori repositori Git:

git add .
git commit -m "Menambahkan route dan menu pelunasan P10"
git push

### F.3 Pengujian Tampilan dan Proses Pelunasan

Pengujian dilakukan untuk memastikan fitur daftar pelunasan dan detail pelunasan dapat berjalan dengan baik. Pengujian dilakukan dengan login sebagai admin, kemudian membuka menu Pelunasan Transaksi.

Hasil pemeriksaan dan pengujian meliputi:

1. Halaman daftar pelunasan berhasil menampilkan transaksi yang masih memiliki kewajiban pembayaran.
2. Tautan Detail / Proses dapat membuka halaman detail transaksi sesuai dengan kode transaksi yang dipilih.
3. Informasi transaksi, identitas penyewa, rincian kendaraan, dan riwayat pembayaran dapat ditampilkan.
4. Formulir pelunasan menyediakan pilihan metode pembayaran tunai dan transfer.
5. Ketika memilih metode transfer, kolom unggah bukti transfer ditampilkan.
6. Formulir pelunasan menggunakan metode POST untuk mengirimkan data ke Controller.
7. Transaksi yang sudah berstatus lunas tidak menampilkan formulir pelunasan kembali sehingga mencegah pembayaran berulang.
8. Pesan keberhasilan atau kegagalan ditampilkan sesuai hasil pemrosesan Controller.
9. Data teks ditampilkan dengan aman menggunakan fungsi escaping `htmlspecialchars()`.

**Kesimpulan:**

Fitur daftar dan detail pelunasan berhasil diimplementasikan menggunakan konsep MVC. Admin dapat melihat transaksi yang masih memiliki kewajiban, memeriksa detail transaksi, memilih metode pembayaran, dan melakukan proses pelunasan. Sistem juga membatasi pelunasan agar tidak dilakukan lebih dari satu kali pada transaksi yang sama.

### G.2 Pengujian Tampilan dan Cetak Dokumen Transaksi

Pengujian dokumen transaksi dilakukan dengan login sebagai admin, kemudian membuka detail transaksi yang telah lunas dan memilih menu Lihat / Cetak Dokumen Transaksi.

Hasil pengujian:
1. Halaman dokumen transaksi berhasil ditampilkan.
2. Informasi kode dan status transaksi dapat ditampilkan.
3. Identitas penyewa ditampilkan sesuai data transaksi.
4. Rincian kendaraan dan subtotal berhasil ditampilkan.
5. Riwayat pembayaran DP dan pelunasan dapat ditampilkan.
6. Ringkasan total transaksi, total pembayaran valid, dan sisa kewajiban ditampilkan.
7. Tombol Cetak / Simpan sebagai PDF dapat digunakan.
8. Pratinjau cetak dapat dibuka dan dokumen dapat disimpan sebagai PDF.
9. Tata letak dokumen diperiksa agar informasi tidak terpotong.

**Kesimpulan:** Fitur dokumen transaksi berhasil diimplementasikan dan diuji sesuai tahapan P10.