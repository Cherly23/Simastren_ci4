<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-0"><?= esc($title) ?></h4></div>
    <a href="<?= base_url('santri') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<form action="<?= $action ?>" method="post">
    <?= csrf_field() ?>
    <?php if (!empty($santri['id_santri'])): ?>
        <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <!-- Data Diri Santri -->
    <div class="form-card mb-3">
        <h6 class="border-bottom pb-2 mb-3" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.04em;color:#6b7280">Data Diri Santri</h6>
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">NIS <span class="text-danger">*</span></label>
                <input type="text" name="nis" class="form-control" required value="<?= esc(old('nis', $santri['nis'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">NIK</label>
                <input type="text" name="nik" class="form-control" maxlength="16" value="<?= esc(old('nik', $santri['nik'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama_santri" class="form-control" required value="<?= esc(old('nama_santri', $santri['nama_santri'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki" <?= old('jenis_kelamin', $santri['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="Perempuan" <?= old('jenis_kelamin', $santri['jenis_kelamin'] ?? '') === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tempat Lahir <span class="text-danger">*</span></label>
                <input type="text" name="tempat_lahir" class="form-control" required value="<?= esc(old('tempat_lahir', $santri['tempat_lahir'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_lahir" class="form-control" required value="<?= esc(old('tanggal_lahir', $santri['tanggal_lahir'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Kewarganegaraan</label>
                <select name="kewarganegaraan" class="form-select">
                    <?php $kwn = old('kewarganegaraan', $santri['kewarganegaraan'] ?? 'WNI'); ?>
                    <option value="WNI" <?= $kwn === 'WNI' ? 'selected' : '' ?>>WNI</option>
                    <option value="WNA" <?= $kwn === 'WNA' ? 'selected' : '' ?>>WNA</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="<?= esc(old('email', $santri['email'] ?? '')) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                <textarea name="alamat" class="form-control" rows="2" required><?= esc(old('alamat', $santri['alamat'] ?? '')) ?></textarea>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">No. HP</label>
                <input type="text" name="no_hp" class="form-control" maxlength="15" value="<?= esc(old('no_hp', $santri['no_hp'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Wali Santri</label>
                <input type="text" name="wali_santri" class="form-control" value="<?= esc(old('wali_santri', $santri['wali_santri'] ?? '')) ?>">
            </div>
        </div>
    </div>

    <!-- Data Pesantren -->
    <div class="form-card mb-3">
        <h6 class="border-bottom pb-2 mb-3" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.04em;color:#6b7280">Data Pesantren</h6>
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal Masuk <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_masuk" class="form-control" required value="<?= esc(old('tanggal_masuk', $santri['tanggal_masuk'] ?? date('Y-m-d'))) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Kelas</label>
                <select name="kelas_id" class="form-select">
                    <option value="">-- Pilih --</option>
                    <?php $kelasId = old('kelas_id', $santri['kelas_id'] ?? ''); ?>
                    <?php foreach ($kelas as $k): ?>
                        <option value="<?= esc($k['id_kelas']) ?>" <?= $kelasId == $k['id_kelas'] ? 'selected' : '' ?>><?= esc($k['nama_kelas']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Kamar</label>
                <input type="text" name="kamar" class="form-control" value="<?= esc(old('kamar', $santri['kamar'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Status</label>
                <div class="form-check form-switch mt-2">
                    <?php $statusVal = old('status', (string)($santri['status'] ?? '1')); ?>
                    <input class="form-check-input" type="checkbox" name="status" value="1" <?= ((string)$statusVal === '1') ? 'checked' : '' ?>>
                    <label class="form-check-label">Aktif</label>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Ayah -->
    <div class="form-card mb-3">
        <h6 class="border-bottom pb-2 mb-3" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.04em;color:#6b7280">Data Ayah</h6>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label fw-semibold">Nama Ayah <small class="text-muted">*</small></label><input type="text" name="ayah_nama" class="form-control" value="<?= esc(old('ayah_nama', $ortu['ayah_nama'] ?? '')) ?>"></div>
            <div class="col-md-3"><label class="form-label fw-semibold">Warga Negara</label><input type="text" name="ayah_warga_negara" class="form-control" value="<?= esc(old('ayah_warga_negara', $ortu['ayah_warga_negara'] ?? '')) ?>"></div>
            <div class="col-md-3"><label class="form-label fw-semibold">Tempat Lahir</label><input type="text" name="ayah_tempat_lahir" class="form-control" value="<?= esc(old('ayah_tempat_lahir', $ortu['ayah_tempat_lahir'] ?? '')) ?>"></div>
            <div class="col-md-2"><label class="form-label fw-semibold">Tgl Lahir</label><input type="date" name="ayah_tanggal_lahir" class="form-control" value="<?= esc(old('ayah_tanggal_lahir', $ortu['ayah_tanggal_lahir'] ?? '')) ?>"></div>
            <div class="col-md-3"><label class="form-label fw-semibold">Pendidikan</label><input type="text" name="ayah_pendidikan_terakhir" class="form-control" value="<?= esc(old('ayah_pendidikan_terakhir', $ortu['ayah_pendidikan_terakhir'] ?? '')) ?>"></div>
            <div class="col-md-3"><label class="form-label fw-semibold">Pekerjaan</label><input type="text" name="ayah_pekerjaan" class="form-control" value="<?= esc(old('ayah_pekerjaan', $ortu['ayah_pekerjaan'] ?? '')) ?>"></div>
            <div class="col-md-3"><label class="form-label fw-semibold">No. HP</label><input type="text" name="ayah_no_hp" class="form-control" maxlength="15" value="<?= esc(old('ayah_no_hp', $ortu['ayah_no_hp'] ?? '')) ?>"></div>
            <div class="col-md-3"><label class="form-label fw-semibold">Alamat</label><textarea name="ayah_alamat" class="form-control" rows="2"><?= esc(old('ayah_alamat', $ortu['ayah_alamat'] ?? '')) ?></textarea></div>
        </div>
    </div>

    <!-- Data Ibu -->
    <div class="form-card mb-3">
        <h6 class="border-bottom pb-2 mb-3" style="font-size:0.8rem;text-transform:uppercase;letter-spacing:0.04em;color:#6b7280">Data Ibu</h6>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label fw-semibold">Nama Ibu <small class="text-muted">*</small></label><input type="text" name="ibu_nama" class="form-control" value="<?= esc(old('ibu_nama', $ortu['ibu_nama'] ?? '')) ?>"></div>
            <div class="col-md-3"><label class="form-label fw-semibold">Warga Negara</label><input type="text" name="ibu_warga_negara" class="form-control" value="<?= esc(old('ibu_warga_negara', $ortu['ibu_warga_negara'] ?? '')) ?>"></div>
            <div class="col-md-3"><label class="form-label fw-semibold">Tempat Lahir</label><input type="text" name="ibu_tempat_lahir" class="form-control" value="<?= esc(old('ibu_tempat_lahir', $ortu['ibu_tempat_lahir'] ?? '')) ?>"></div>
            <div class="col-md-2"><label class="form-label fw-semibold">Tgl Lahir</label><input type="date" name="ibu_tanggal_lahir" class="form-control" value="<?= esc(old('ibu_tanggal_lahir', $ortu['ibu_tanggal_lahir'] ?? '')) ?>"></div>
            <div class="col-md-3"><label class="form-label fw-semibold">Pendidikan</label><input type="text" name="ibu_pendidikan_terakhir" class="form-control" value="<?= esc(old('ibu_pendidikan_terakhir', $ortu['ibu_pendidikan_terakhir'] ?? '')) ?>"></div>
            <div class="col-md-3"><label class="form-label fw-semibold">Pekerjaan</label><input type="text" name="ibu_pekerjaan" class="form-control" value="<?= esc(old('ibu_pekerjaan', $ortu['ibu_pekerjaan'] ?? '')) ?>"></div>
            <div class="col-md-3"><label class="form-label fw-semibold">No. HP</label><input type="text" name="ibu_no_hp" class="form-control" maxlength="15" value="<?= esc(old('ibu_no_hp', $ortu['ibu_no_hp'] ?? '')) ?>"></div>
            <div class="col-md-3"><label class="form-label fw-semibold">Alamat</label><textarea name="ibu_alamat" class="form-control" rows="2"><?= esc(old('ibu_alamat', $ortu['ibu_alamat'] ?? '')) ?></textarea></div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Simpan Semua</button>
        <a href="<?= base_url('santri') ?>" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>
