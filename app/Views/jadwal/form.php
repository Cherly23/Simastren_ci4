<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-0"><?= esc($title) ?></h4></div>
    <a href="<?= base_url('jadwal') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="form-card">
    <form action="<?= $action ?>" method="post">
        <?= csrf_field() ?>
        <?php if (!empty($jadwal['id_jadwal'])): ?>
            <input type="hidden" name="_method" value="PUT">
        <?php endif; ?>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Hari <span class="text-danger">*</span></label>
                <select name="hari" class="form-select" required>
                    <option value="">-- Pilih Hari --</option>
                    <?php foreach ($hari as $h): ?>
                        <option value="<?= $h ?>" <?= ($jadwal['hari'] ?? '') === $h ? 'selected' : '' ?>><?= $h ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Jam Mulai</label>
                <input type="time" name="jam_mulai" class="form-control" value="<?= esc(substr((string)($jadwal['jam_mulai'] ?? ''), 0, 5)) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Jam Selesai</label>
                <input type="time" name="jam_selesai" class="form-control" value="<?= esc(substr((string)($jadwal['jam_selesai'] ?? ''), 0, 5)) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                <select name="id_kelas" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    <?php foreach ($kelas as $k): ?>
                        <option value="<?= esc($k['id_kelas']) ?>" <?= ($jadwal['id_kelas'] ?? '') == $k['id_kelas'] ? 'selected' : '' ?>><?= esc($k['nama_kelas']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kitab <span class="text-danger">*</span></label>
                <select name="id_kitab" class="form-select" required>
                    <option value="">-- Pilih Kitab --</option>
                    <?php foreach ($kitab as $k): ?>
                        <option value="<?= $k['id_kitab'] ?>" <?= (string)($jadwal['id_kitab'] ?? '') === (string)$k['id_kitab'] ? 'selected' : '' ?>><?= esc($k['nama_kitab']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Ustadz <span class="text-danger">*</span></label>
                <select name="id_ustadz" class="form-select" required>
                    <option value="">-- Pilih Ustadz --</option>
                    <?php foreach ($ustadz as $u): ?>
                        <option value="<?= $u['id_ustadz'] ?>" <?= (string)($jadwal['id_ustadz'] ?? '') === (string)$u['id_ustadz'] ? 'selected' : '' ?>><?= esc($u['nama_ustadz']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Simpan</button>
            <a href="<?= base_url('jadwal') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
