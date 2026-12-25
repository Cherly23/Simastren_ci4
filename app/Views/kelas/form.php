<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-0"><?= esc($title) ?></h4></div>
    <a href="<?= base_url('kelas') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="form-card">
    <form action="<?= $action ?>" method="post">
        <?= csrf_field() ?>
        <?php if (!empty($kelas['id_kelas'])): ?>
            <input type="hidden" name="_method" value="PUT">
        <?php endif; ?>
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">ID Kelas</label>
                <input type="text" name="id_kelas" class="form-control" placeholder="Otomatis, mis. K00001" value="<?= esc($kelas['id_kelas'] ?? old('id_kelas') ?? '') ?>" <?= !empty($kelas['id_kelas']) ? 'readonly' : '' ?>>
                <?php if (empty($kelas['id_kelas'])): ?>
                    <small class="text-muted">Kosongkan agar dibuat otomatis.</small>
                <?php endif; ?>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Nama Kelas <span class="text-danger">*</span></label>
                <input type="text" name="nama_kelas" class="form-control" required value="<?= esc($kelas['nama_kelas'] ?? old('nama_kelas') ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Tingkat</label>
                <input type="text" name="tingkat_pendidikan" class="form-control" value="<?= esc($kelas['tingkat_pendidikan'] ?? old('tingkat_pendidikan') ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Sub Tingkatan</label>
                <input type="text" name="sub_tingkatan" class="form-control" value="<?= esc($kelas['sub_tingkatan'] ?? old('sub_tingkatan') ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Wali Ustadz <span class="text-danger">*</span></label>
                <select name="wali_ustadz_id" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <?php foreach ($ustadz as $u): ?>
                        <option value="<?= $u['id_ustadz'] ?>" <?= (string)($kelas['wali_ustadz_id'] ?? '') === (string)$u['id_ustadz'] ? 'selected' : '' ?>><?= esc($u['nama_ustadz']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Simpan</button>
            <a href="<?= base_url('kelas') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
