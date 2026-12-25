<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php $f = $filters ?? ['dari' => '', 'sampai' => '', 'q' => '', 'status' => '']; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="fw-bold mb-0"><i class="bi bi-journal-text me-2 text-primary"></i>Log Login</h4></div>
    <a href="<?= base_url('log/santri') ?>" class="btn btn-outline-primary btn-sm">Log Perubahan Santri <i class="bi bi-arrow-right"></i></a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <form method="get" action="<?= base_url('log/login') ?>" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label mb-1 small text-muted">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control form-control-sm" value="<?= esc($f['dari']) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small text-muted">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control form-control-sm" value="<?= esc($f['sampai']) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1 small text-muted">Status Login</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <?php foreach (['Sukses', 'Gagal', 'Logout'] as $st): ?>
                        <option value="<?= $st ?>" <?= $f['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1 small text-muted">Cari Nama / Email</label>
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Ketik nama atau email..." value="<?= esc($f['q']) ?>">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="<?= base_url('log/login') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x-circle me-1"></i>Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table id="tableLogLogin" class="table table-hover data-table">
            <thead class="table-primary">
                <tr><th>No</th><th>Nama</th><th>Email</th><th>Waktu</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($logs as $l): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($l['username'] ?? '-') ?></td>
                    <td><?= esc($l['email']) ?></td>
                    <td><small><?= esc(date('d M Y H:i:s', strtotime($l['waktu_login']))) ?></small></td>
                    <td><?= $l['status_login'] === 'Sukses' ? '<span class="badge bg-success badge-status">Sukses</span>' : ($l['status_login'] === 'Logout' ? '<span class="badge bg-secondary badge-status">Logout</span>' : '<span class="badge bg-danger badge-status">Gagal</span>') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
