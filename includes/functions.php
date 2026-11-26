<?php
function rupiah($angka)
{
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

function bersihkan($data)
{
    return htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8');
}

function validasi_transaksi($tanggal, $kategori_id, $jenis, $jumlah)
{
    $errors = [];
    $dt = DateTime::createFromFormat('Y-m-d', (string)$tanggal);
    if (!$dt || $dt->format('Y-m-d') !== $tanggal) {
        $errors[] = 'Tanggal tidak valid.';
    }
    if (!filter_var($kategori_id, FILTER_VALIDATE_INT) || (int)$kategori_id <= 0) {
        $errors[] = 'Kategori wajib dipilih.';
    }
    if (!in_array($jenis, ['pemasukan', 'pengeluaran'], true)) {
        $errors[] = 'Jenis transaksi tidak valid.';
    }
    if (!is_numeric($jumlah) || (float)$jumlah <= 0) {
        $errors[] = 'Jumlah harus berupa angka positif.';
    }

    return $errors;
}

function validasi_kategori($nama_kategori, $jenis)
{
    $errors = [];
    if (trim($nama_kategori) === '' || mb_strlen($nama_kategori) > 50) {
        $errors[] = 'Nama kategori wajib diisi (maks. 50 karakter).';
    }
    if (!in_array($jenis, ['pemasukan', 'pengeluaran'], true)) {
        $errors[] = 'Jenis kategori tidak valid.';
    }

    return $errors;
}

function kategori_sesuai_jenis(mysqli $db, int $kategori_id, string $jenis): bool
{
    $s = $db->prepare('SELECT id FROM tb_kategori WHERE id=? AND jenis=?');
    $s->bind_param('is', $kategori_id, $jenis);
    $s->execute();
    $ok = $s->get_result()->num_rows === 1;
    $s->close();

    return $ok;
}
