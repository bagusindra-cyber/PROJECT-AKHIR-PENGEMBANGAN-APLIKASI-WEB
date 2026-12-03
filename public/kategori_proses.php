<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

wajib_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kategori.php');
    exit;
}

$aksi = $_POST['aksi'] ?? '';
if (in_array($aksi, ['tambah', 'ubah'], true)) {
    $nama = trim($_POST['nama_kategori'] ?? '');
    $jenis = $_POST['jenis'] ?? '';
    $err = validasi_kategori($nama, $jenis);

    if ($err) {
        header('Location: kategori.php?error=' . urlencode(implode(' ', $err)));
        exit;
    }

    if ($aksi === 'tambah') {
        $s = $koneksi->prepare('INSERT INTO tb_kategori(nama_kategori,jenis) VALUES(?,?)');
        $s->bind_param('ss', $nama, $jenis);
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $s = $koneksi->prepare('UPDATE tb_kategori SET nama_kategori=?,jenis=? WHERE id=?');
        $s->bind_param('ssi', $nama, $jenis, $id);
    }

    $s->execute();
    $s->close();
    $msg = 'Kategori berhasil ' . ($aksi === 'tambah' ? 'ditambahkan' : 'diubah') . '.';
} elseif ($aksi === 'hapus') {
    $id = (int)($_POST['id'] ?? 0);
    $s = $koneksi->prepare('DELETE FROM tb_kategori WHERE id=?');
    $s->bind_param('i', $id);

    try {
        $s->execute();
        $s->close();
        header('Location: kategori.php?pesan=' . urlencode('Kategori berhasil dihapus.'));
        exit;
    } catch (mysqli_sql_exception $e) {
        $s->close();
        header('Location: kategori.php?error=' . urlencode('Kategori tidak dapat dihapus karena digunakan transaksi.'));
        exit;
    }
} else {
    header('Location: kategori.php?error=' . urlencode('Aksi tidak dikenali.'));
    exit;
}

header('Location: kategori.php?pesan=' . urlencode($msg));
exit;
