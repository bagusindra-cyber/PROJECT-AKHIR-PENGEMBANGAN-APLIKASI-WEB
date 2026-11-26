<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

wajib_login();

$admin = is_admin();
$uid = user_id_login();
$kategori = $koneksi->query('SELECT * FROM tb_kategori ORDER BY nama_kategori')->fetch_all(MYSQLI_ASSOC);

$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';
$fk = (int)($_GET['kategori_id'] ?? 0);
$fj = $_GET['jenis'] ?? '';
$where = [];
$params = [];
$types = '';

if (!$admin) {
    $where[] = 't.user_id=?';
    $params[] = $uid;
    $types .= 'i';
}
if ($dari !== '') {
    $where[] = 't.tanggal>=?';
    $params[] = $dari;
    $types .= 's';
}
if ($sampai !== '') {
    $where[] = 't.tanggal<=?';
    $params[] = $sampai;
    $types .= 's';
}
if ($fk > 0) {
    $where[] = 't.kategori_id=?';
    $params[] = $fk;
    $types .= 'i';
}
if (in_array($fj, ['pemasukan', 'pengeluaran'], true)) {
    $where[] = 't.jenis=?';
    $params[] = $fj;
    $types .= 's';
}

$sql = 'SELECT t.*,k.nama_kategori,u.nama nama_user FROM tb_transaksi t JOIN tb_kategori k ON k.id=t.kategori_id JOIN tb_user u ON u.id=t.user_id';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY t.tanggal DESC,t.id DESC';
$s = $koneksi->prepare($sql);
if ($params) {
    $s->bind_param($types, ...$params);
}
$s->execute();
$list = $s->get_result()->fetch_all(MYSQLI_ASSOC);
$s->close();
$pesan = $_GET['pesan'] ?? '';
$error = $_GET['error'] ?? '';
$judul_halaman = 'Transaksi';
require __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><?= $admin ? 'Semua Transaksi' : 'Transaksi Saya' ?></h3>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
        + Tambah Transaksi
    </button>
</div>
<?php if ($pesan): ?>
    <div class="alert alert-success py-2"><?= bersihkan($pesan) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger py-2"><?= bersihkan($error) ?></div>
<?php endif; ?>
<form method="get" class="row g-2 align-items-end mb-3 bg-white p-3 border rounded">
    <div class="col-auto">
        <label class="form-label small">Dari tanggal</label>
        <input type="date" name="dari" value="<?= bersihkan($dari) ?>" class="form-control form-control-sm">
    </div>
    <div class="col-auto">
        <label class="form-label small">Sampai tanggal</label>
        <input type="date" name="sampai" value="<?= bersihkan($sampai) ?>" class="form-control form-control-sm">
    </div>
    <div class="col-auto">
        <label class="form-label small">Kategori</label>
        <select name="kategori_id" class="form-select form-select-sm">
            <option value="">Semua</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= $k['id'] ?>" <?= $fk === $k['id'] ? 'selected' : '' ?>>
                    <?= bersihkan($k['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-auto">
        <label class="form-label small">Jenis</label>
        <select name="jenis" class="form-select form-select-sm">
            <option value="">Semua</option>
            <option value="pemasukan" <?= $fj === 'pemasukan' ? 'selected' : '' ?>>Pemasukan</option>
            <option value="pengeluaran" <?= $fj === 'pengeluaran' ? 'selected' : '' ?>>Pengeluaran</option>
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-sm btn-secondary">Filter</button>
        <a href="transaksi.php" class="btn btn-sm btn-outline-secondary">Reset</a>
    </div>
</form>
<div class="table-responsive">
    <table class="table table-bordered bg-white">
        <thead class="table-light">
            <tr>
                <th>Tanggal</th>
                <?php if ($admin): ?>
                    <th>Pemilik</th>
                <?php endif; ?>
                <th>Kategori</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$list): ?>
                <tr>
                    <td colspan="<?= $admin ? 7 : 6 ?>" class="text-center text-muted">Belum ada transaksi.</td>
                </tr>
            <?php endif; ?>
            <?php foreach ($list as $t): ?>
                <tr>
                    <td><?= bersihkan($t['tanggal']) ?></td>
                    <?php if ($admin): ?>
                        <td><?= bersihkan($t['nama_user']) ?></td>
                    <?php endif; ?>
                    <td><?= bersihkan($t['nama_kategori']) ?></td>
                    <td>
                        <span class="badge <?= $t['jenis'] === 'pemasukan' ? 'text-bg-success' : 'text-bg-danger' ?>">
                            <?= bersihkan($t['jenis']) ?>
                        </span>
                    </td>
                    <td><?= rupiah($t['jumlah']) ?></td>
                    <td><?= bersihkan($t['keterangan'] ?? '') ?></td>
                    <td class="text-nowrap">
                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#edit<?= $t['id'] ?>">
                            Ubah
                        </button>
                        <form class="d-inline" method="post" action="transaksi_proses.php" onsubmit="return confirm('Hapus transaksi ini?')">
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id" value="<?= $t['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                <div class="modal fade" id="edit<?= $t['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <form class="modal-content" method="post" action="transaksi_proses.php">
                            <div class="modal-header">
                                <h5 class="modal-title">Ubah Transaksi</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="aksi" value="ubah">
                                <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                <label class="form-label">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control mb-3" value="<?= bersihkan($t['tanggal']) ?>" required>
                                <label class="form-label">Kategori</label>
                                <select name="kategori_id" class="form-select mb-3" required>
                                    <?php foreach ($kategori as $k): ?>
                                        <option value="<?= $k['id'] ?>" <?= $t['kategori_id'] == $k['id'] ? 'selected' : '' ?>>
                                            <?= bersihkan($k['nama_kategori']) ?> (<?= bersihkan($k['jenis']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <label class="form-label">Jenis</label>
                                <select name="jenis" class="form-select mb-3">
                                    <option value="pemasukan" <?= $t['jenis'] === 'pemasukan' ? 'selected' : '' ?>>Pemasukan</option>
                                    <option value="pengeluaran" <?= $t['jenis'] === 'pengeluaran' ? 'selected' : '' ?>>Pengeluaran</option>
                                </select>
                                <label class="form-label">Jumlah</label>
                                <input type="number" name="jumlah" min="0.01" step="0.01" class="form-control mb-3" value="<?= bersihkan($t['jumlah']) ?>" required>
                                <label class="form-label">Keterangan</label>
                                <input name="keterangan" maxlength="255" class="form-control" value="<?= bersihkan($t['keterangan'] ?? '') ?>">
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
</div>
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="post" action="transaksi_proses.php">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="aksi" value="tambah">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control mb-3" value="<?= date('Y-m-d') ?>" required>
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select mb-3" required>
                    <option value="" selected disabled>Pilih kategori</option>
                    <?php foreach ($kategori as $k): ?>
                        <option value="<?= $k['id'] ?>">
                            <?= bersihkan($k['nama_kategori']) ?> (<?= bersihkan($k['jenis']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <label class="form-label">Jenis</label>
                <select name="jenis" class="form-select mb-3">
                    <option value="pemasukan">Pemasukan</option>
                    <option value="pengeluaran">Pengeluaran</option>
                </select>
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" min="0.01" step="0.01" class="form-control mb-3" required>
                <label class="form-label">Keterangan</label>
                <input name="keterangan" maxlength="255" class="form-control">
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
