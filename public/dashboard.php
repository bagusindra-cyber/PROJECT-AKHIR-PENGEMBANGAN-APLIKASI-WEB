<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

wajib_login();

$admin = is_admin();
$uid = user_id_login();
$periode = $_GET['periode'] ?? 'bulanan';
$bulan = (int)($_GET['bulan'] ?? date('m'));
$tahun = (int)($_GET['tahun'] ?? date('Y'));
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$filterUser = $admin ? '' : ' AND user_id=?';

if ($periode === 'harian') {
    $sql = "SELECT jenis,SUM(jumlah) total FROM tb_transaksi WHERE tanggal=?"
        . ($admin ? '' : ' AND user_id=?')
        . ' GROUP BY jenis';
    $s = $koneksi->prepare($sql);
    if ($admin) {
        $s->bind_param('s', $tanggal);
    } else {
        $s->bind_param('si', $tanggal, $uid);
    }
} else {
    $sql = 'SELECT jenis,SUM(jumlah) total FROM tb_transaksi WHERE MONTH(tanggal)=? AND YEAR(tanggal)=?'
        . ($admin ? '' : ' AND user_id=?')
        . ' GROUP BY jenis';
    $s = $koneksi->prepare($sql);
    if ($admin) {
        $s->bind_param('ii', $bulan, $tahun);
    } else {
        $s->bind_param('iii', $bulan, $tahun, $uid);
    }
}

$s->execute();
$r = $s->get_result();
$income = 0;
$expense = 0;
while ($row = $r->fetch_assoc()) {
    if ($row['jenis'] === 'pemasukan') {
        $income = (float)$row['total'];
    } else {
        $expense = (float)$row['total'];
    }
}
$s->close();

$sqlSaldo = "SELECT COALESCE(SUM(CASE WHEN jenis='pemasukan' THEN jumlah ELSE -jumlah END),0) saldo "
    . 'FROM tb_transaksi'
    . ($admin ? '' : ' WHERE user_id=?');
$s = $koneksi->prepare($sqlSaldo);
if (!$admin) {
    $s->bind_param('i', $uid);
}
$s->execute();
$saldo = (float)$s->get_result()->fetch_assoc()['saldo'];
$s->close();

$judul_halaman = 'Dashboard';
require __DIR__ . '/../includes/header.php';
?>
<h3 class="mb-4">Dashboard <?= $admin ? 'Admin' : 'User' ?> &amp; Rekap Keuangan</h3>
<form method="get" class="row g-2 align-items-end mb-4">
    <div class="col-auto">
        <label class="form-label small">Periode</label>
        <select name="periode" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="bulanan" <?= $periode === 'bulanan' ? 'selected' : '' ?>>Bulanan</option>
            <option value="harian" <?= $periode === 'harian' ? 'selected' : '' ?>>Harian</option>
        </select>
    </div>
    <?php if ($periode === 'harian'): ?>
        <div class="col-auto">
            <label class="form-label small">Tanggal</label>
            <input type="date" name="tanggal" value="<?= bersihkan($tanggal) ?>" class="form-control form-control-sm">
        </div>
    <?php else: ?>
        <div class="col-auto">
            <label class="form-label small">Bulan</label>
            <input type="number" name="bulan" min="1" max="12" value="<?= $bulan ?>" class="form-control form-control-sm" style="width:90px">
        </div>
        <div class="col-auto">
            <label class="form-label small">Tahun</label>
            <input type="number" name="tahun" value="<?= $tahun ?>" class="form-control form-control-sm" style="width:100px">
        </div>
    <?php endif; ?>
    <div class="col-auto">
        <button class="btn btn-primary btn-sm">Tampilkan</button>
    </div>
</form>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-bg-success h-100">
            <div class="card-body">
                <h6>Total Pemasukan (periode)</h6>
                <p class="fs-4 fw-bold mb-0"><?= rupiah($income) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-danger h-100">
            <div class="card-body">
                <h6>Total Pengeluaran (periode)</h6>
                <p class="fs-4 fw-bold mb-0"><?= rupiah($expense) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-primary h-100">
            <div class="card-body">
                <h6>Saldo <?= $admin ? 'Seluruh Data' : 'Pribadi' ?></h6>
                <p class="fs-4 fw-bold mb-0"><?= rupiah($saldo) ?></p>
            </div>
        </div>
    </div>
</div>
<?php if ($saldo < 0): ?>
    <div class="alert alert-warning">Peringatan: pengeluaran <?= $admin ? 'seluruh pengguna' : 'Anda' ?> sudah melebihi pemasukan (saldo minus).</div>
<?php endif; ?>
<p class="text-muted">Rekap ini <?= $admin ? 'mencakup seluruh pengguna.' : 'hanya menampilkan data akun Anda.' ?></p>
<a href="transaksi.php" class="btn btn-outline-primary btn-sm">Lihat transaksi »</a>
<?php if ($admin): ?>
    <a href="kategori.php" class="btn btn-outline-secondary btn-sm ms-2">Kelola kategori</a>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
