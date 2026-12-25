<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php $f = $filters ?? ['dari' => '', 'sampai' => '', 'q' => '']; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="fw-bold mb-0"><i class="bi bi-journal-text me-2 text-warning"></i>Log Perubahan Santri</h4></div>
    <a href="<?= base_url('log/login') ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-left me-1"></i>Log Login</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <form method="get" action="<?= base_url('log/santri') ?>" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label mb-1 small text-muted">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control form-control-sm" value="<?= esc($f['dari']) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small text-muted">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control form-control-sm" value="<?= esc($f['sampai']) ?>">
            </div>
            <div class="col-md-5">
                <label class="form-label mb-1 small text-muted">Cari Nama / Email / Keterangan</label>
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Ketik untuk memfilter..." value="<?= esc($f['q']) ?>">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="<?= base_url('log/santri') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x-circle me-1"></i>Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table id="tableLogSantri" class="table table-hover data-table">
            <thead class="table-warning">
                <tr><th>No</th><th>Nama</th><th>Email</th><th>Waktu</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($logs as $l): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($l['username'] ?? '-') ?></td>
                    <td><?= esc($l['email']) ?></td>
                    <td><small><?= esc($l['waktu_perubahan'] ? date('d M Y H:i:s', strtotime($l['waktu_perubahan'])) : '-') ?></small></td>
                    <td><?= esc($l['keterangan']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
