# Sistem Pencatatan Keuangan Sederhana
PHP Native + MySQLi — 2 role: Admin dan User

## Role dan hak akses
- **Admin:** melihat rekap semua pengguna, mengelola kategori, serta melihat/mengubah/menghapus semua transaksi.
- **User:** melihat rekap dan CRUD transaksi miliknya sendiri; tidak dapat mengakses halaman kategori atau transaksi orang lain.

## Struktur
- `config/database.php`: koneksi MySQLi.
- `includes/auth.php`: session login, guard login, guard admin.
- `includes/functions.php`: helper output, validasi dan pemeriksaan kategori.
- `public/login.php`: autentikasi role.
- `public/dashboard.php`: rekap harian/bulanan dan saldo berdasarkan role.
- `public/kategori.php`, `kategori_proses.php`: CRUD kategori khusus admin.
- `public/transaksi.php`, `transaksi_proses.php`: CRUD transaksi dengan owner restriction, filter.
- `sql/keuangan.sql`: schema dan data demo.

## Cara menjalankan (XAMPP/Laragon)
1. Extract folder `keuangan-app` ke folder web root (XAMPP `htdocs`, Laragon `www`).
2. Jalankan Apache dan MySQL.
3. Import `sql/keuangan.sql` melalui phpMyAdmin. Script membuat `db_keuangan` dan 3 tabel: `tb_user`, `tb_kategori`, `tb_transaksi`.
4. Buka `http://localhost/keuangan-app/public/`.

## Akun demo
- Admin: `admin` / `admin123`
- User: `user` / `user123`

## Catatan implementasi
- Password tersimpan sebagai hash dan diverifikasi dengan `password_verify()`.
- Query input menggunakan prepared statements MySQLi.
- Role diperiksa server-side; user hanya dapat mengubah/menghapus transaksi miliknya sendiri.
- Transaksi baru otomatis terkait akun yang sedang login (`user_id`).
- Nominal harus lebih dari 0, tanggal valid, dan kategori harus sesuai jenis transaksi.
- Admin bisa melihat transaksi seluruh pengguna; user hanya melihat data sendiri.

## Screenshot laporan
Ambil screenshot langsung dari server lokal: login admin, dashboard admin, halaman kategori, transaksi admin, login user, dashboard user, transaksi user, serta struktur dan isi tabel di phpMyAdmin. Screenshot hasil nyata tidak dibuat oleh paket ini.
