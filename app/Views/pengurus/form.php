<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-0"><?= esc($title) ?></h4></div>
    <a href="<?= base_url('pengurus') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="form-card">
    <form action="<?= $action ?>" method="post">
        <?= csrf_field() ?>
        <?php if (!empty($pengurus['id_pengurus'])): ?>
            <input type="hidden" name="_method" value="PUT">
        <?php endif; ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Ustadz <span class="text-danger">*</span></label>
                <select name="id_ustadz" class="form-select" required>
                    <option value="">-- Pilih Ustadz --</option>
                    <?php foreach ($ustadz as $u): ?>
                        <option value="<?= $u['id_ustadz'] ?>" <?= (string)($pengurus['id_ustadz'] ?? '') === (string)$u['id_ustadz'] ? 'selected' : '' ?>><?= esc($u['nama_ustadz']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Jabatan <span class="text-danger">*</span></label>
                <input type="text" name="jabatan" class="form-control" required value="<?= esc($pengurus['jabatan'] ?? '') ?>">
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Simpan</button>
            <a href="<?= base_url('pengurus') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
