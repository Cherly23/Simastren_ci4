<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-0"><?= esc($title) ?></h4></div>
    <a href="<?= base_url('ustadz') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="form-card">
    <form action="<?= $action ?>" method="post">
        <?= csrf_field() ?>
        <?php if (!empty($ustadz['id_ustadz'])): ?>
            <input type="hidden" name="_method" value="PUT">
        <?php endif; ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                <input type="text" name="nama_ustadz" class="form-control" required value="<?= esc($ustadz['nama_ustadz'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki" <?= ($ustadz['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="Perempuan" <?= ($ustadz['jenis_kelamin'] ?? '') === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">No. HP</label>
                <input type="text" name="no_hp" class="form-control" maxlength="15" value="<?= esc($ustadz['no_hp'] ?? '') ?>">
            </div>
            <div class="col-md-12">
                <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                <textarea name="alamat" class="form-control" rows="3" required><?= esc($ustadz['alamat'] ?? '') ?></textarea>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Simpan</button>
            <a href="<?= base_url('ustadz') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
