<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: transaksi.php');
    exit;
}

$aksi = $_POST['aksi'] ?? '';
$uid = user_id_login();
$admin = is_admin();

if (in_array($aksi, ['tambah', 'ubah'], true)) {
    $tanggal = $_POST['tanggal'] ?? '';
    $kategori = (int)($_POST['kategori_id'] ?? 0);
    $jenis = $_POST['jenis'] ?? '';
    $jumlah = $_POST['jumlah'] ?? '';
    $ket = trim($_POST['keterangan'] ?? '');

    $err = validasi_transaksi($tanggal, $kategori, $jenis, $jumlah);
    if (!$err && !kategori_sesuai_jenis($koneksi, $kategori, $jenis)) {
        $err[] = 'Kategori harus sesuai jenis transaksi.';
    }
    if ($err) {
        header('Location: transaksi.php?error=' . urlencode(implode(' ', $err)));
        exit;
    }
    $jumlah = (float)$jumlah;

    if ($aksi === 'tambah') {
        $s = $koneksi->prepare('INSERT INTO tb_transaksi(tanggal,kategori_id,user_id,jenis,jumlah,keterangan) VALUES(?,?,?,?,?,?)');
        $s->bind_param('siisds', $tanggal, $kategori, $uid, $jenis, $jumlah, $ket);
        $s->execute();
        $s->close();
        $msg = 'Transaksi berhasil ditambahkan.';
    } else {
        $id = (int)($_POST['id'] ?? 0);
        if ($admin) {
            $s = $koneksi->prepare('UPDATE tb_transaksi SET tanggal=?,kategori_id=?,jenis=?,jumlah=?,keterangan=? WHERE id=?');
            $s->bind_param('sisdsi', $tanggal, $kategori, $jenis, $jumlah, $ket, $id);
        } else {
            $s = $koneksi->prepare('UPDATE tb_transaksi SET tanggal=?,kategori_id=?,jenis=?,jumlah=?,keterangan=? WHERE id=? AND user_id=?');
            $s->bind_param('sisdsii', $tanggal, $kategori, $jenis, $jumlah, $ket, $id, $uid);
        }

        $s->execute();
        $affected = $s->affected_rows;
        $s->close();
        $msg = $affected ? 'Transaksi berhasil diubah.' : 'Data tidak ditemukan atau bukan milik Anda.';
    }
} elseif ($aksi === 'hapus') {
    $id = (int)($_POST['id'] ?? 0);
    if ($admin) {
        $s = $koneksi->prepare('DELETE FROM tb_transaksi WHERE id=?');
        $s->bind_param('i', $id);
    } else {
        $s = $koneksi->prepare('DELETE FROM tb_transaksi WHERE id=? AND user_id=?');
        $s->bind_param('ii', $id, $uid);
    }

    $s->execute();
    $affected = $s->affected_rows;
    $s->close();
    $msg = $affected ? 'Transaksi berhasil dihapus.' : 'Data tidak ditemukan atau bukan milik Anda.';
} else {
    $msg = 'Aksi tidak dikenali.';
}

header('Location: transaksi.php?pesan=' . urlencode($msg));
exit;
