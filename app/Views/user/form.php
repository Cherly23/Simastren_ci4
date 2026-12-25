<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php $canEditRole = $canEditRole ?? true; $backUrl = $canEditRole ? base_url('user') : base_url('/'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-0"><?= esc($title) ?></h4></div>
    <a href="<?= $backUrl ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="form-card">
    <form action="<?= $action ?>" method="post">
        <?= csrf_field() ?>
        <?php if (!empty($user['id_user'])): ?>
            <input type="hidden" name="_method" value="PUT">
        <?php endif; ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                <input type="text" name="username" class="form-control" required value="<?= esc($user['username'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" required value="<?= esc($user['email'] ?? '') ?>">
            </div>
            <div class="col-md-<?= $canEditRole ? '4' : '6' ?>">
                <label class="form-label fw-semibold">Password <?= empty($user['id_user']) ? '<span class="text-danger">*</span>' : '<small class="text-muted">(kosongkan jika tidak diubah)</small>' ?></label>
                <input type="password" name="password" class="form-control" <?= empty($user['id_user']) ? 'required' : '' ?>>
            </div>
            <?php if ($canEditRole): ?>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Role</label>
                <select name="role" class="form-select">
                    <option value="Admin" <?= ($user['role'] ?? '') === 'Admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="Operator" <?= ($user['role'] ?? '') === 'Operator' ? 'selected' : '' ?>>Operator</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="1" <?= (int)($user['status'] ?? 1) === 1 ? 'selected' : '' ?>>Aktif</option>
                    <option value="0" <?= (int)($user['status'] ?? 1) === 0 ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
            <?php else: ?>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Role</label>
                <input type="text" class="form-control" value="<?= esc($user['role'] ?? '') ?>" disabled>
                <div class="form-text">Role hanya bisa diubah oleh admin.</div>
            </div>
            <?php endif; ?>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Simpan</button>
            <a href="<?= $backUrl ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
