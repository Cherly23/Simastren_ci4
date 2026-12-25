<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-0"><?= esc($title) ?></h4></div>
    <a href="<?= base_url('kitab') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="form-card">
    <form action="<?= $action ?>" method="post">
        <?= csrf_field() ?>
        <?php if (!empty($kitab['id_kitab'])): ?>
            <input type="hidden" name="_method" value="PUT">
        <?php endif; ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Kitab <span class="text-danger">*</span></label>
                <input type="text" name="nama_kitab" class="form-control" required value="<?= esc($kitab['nama_kitab'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori Kitab</label>
                <input type="text" name="kategori_kitab" class="form-control" value="<?= esc($kitab['kategori_kitab'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Ustadz Pengampu <span class="text-danger">*</span></label>
                <select name="ustadz_id" class="form-select" required>
                    <option value="">-- Pilih Ustadz --</option>
                    <?php foreach ($ustadz as $u): ?>
                        <option value="<?= $u['id_ustadz'] ?>" <?= (string)($kitab['ustadz_id'] ?? '') === (string)$u['id_ustadz'] ? 'selected' : '' ?>><?= esc($u['nama_ustadz']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kelas</label>
                <select name="kelas_id" class="form-select">
                    <option value="">-- Pilih Kelas --</option>
                    <?php foreach ($kelas as $k): ?>
                        <option value="<?= esc($k['id_kelas']) ?>" <?= ($kitab['kelas_id'] ?? '') == $k['id_kelas'] ? 'selected' : '' ?>><?= esc($k['nama_kelas']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Simpan</button>
            <a href="<?= base_url('kitab') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
