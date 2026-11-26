<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

wajib_admin();

$kategori_list = $koneksi->query('SELECT * FROM tb_kategori ORDER BY jenis,nama_kategori')->fetch_all(MYSQLI_ASSOC);
$pesan = $_GET['pesan'] ?? '';
$error = $_GET['error'] ?? '';
$judul_halaman = 'Kategori';
require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Kategori</h3>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
        + Tambah Kategori
    </button>
</div>
<?php if ($pesan): ?>
    <div class="alert alert-success py-2"><?= bersihkan($pesan) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger py-2"><?= bersihkan($error) ?></div>
<?php endif; ?>
<table class="table table-bordered bg-white">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Nama</th>
            <th>Jenis</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($kategori_list as $i => $k): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= bersihkan($k['nama_kategori']) ?></td>
                <td><?= bersihkan($k['jenis']) ?></td>
                <td>
                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#edit<?= $k['id'] ?>">
                        Ubah
                    </button>
                    <form class="d-inline" method="post" action="kategori_proses.php" onsubmit="return confirm('Hapus kategori?')">
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id" value="<?= $k['id'] ?>">
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            <div class="modal fade" id="edit<?= $k['id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                    <form class="modal-content" method="post" action="kategori_proses.php">
                        <div class="modal-header">
                            <h5>Ubah Kategori</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="aksi" value="ubah">
                            <input type="hidden" name="id" value="<?= $k['id'] ?>">
                            <label class="form-label">Nama</label>
                            <input name="nama_kategori" class="form-control mb-3" maxlength="50" required value="<?= bersihkan($k['nama_kategori']) ?>">
                            <label class="form-label">Jenis</label>
                            <select name="jenis" class="form-select">
                                <option value="pemasukan" <?= $k['jenis'] === 'pemasukan' ? 'selected' : '' ?>>Pemasukan</option>
                                <option value="pengeluaran" <?= $k['jenis'] === 'pengeluaran' ? 'selected' : '' ?>>Pengeluaran</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </tbody>
</table>
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="post" action="kategori_proses.php">
            <div class="modal-header">
                <h5>Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="aksi" value="tambah">
                <label class="form-label">Nama kategori</label>
                <input name="nama_kategori" class="form-control mb-3" maxlength="50" required>
                <label class="form-label">Jenis</label>
                <select name="jenis" class="form-select">
                    <option value="pemasukan">Pemasukan</option>
                    <option value="pengeluaran">Pengeluaran</option>
                </select>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
