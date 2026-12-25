<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-0">Data Kelas</h4></div>
    <a href="<?= base_url('kelas/new') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-end" data-filter-scope>
            <div class="col-md-4">
                <label class="form-label mb-1 small text-muted">Tingkat</label>
                <select class="form-select form-select-sm" data-filter-table="#tableKelas" data-filter-column="3" data-filter-exact="true">
                    <option value="">Semua Tingkat</option>
                    <?php
                    $tingkatOptions = [];
                    foreach ($kelas as $k) { $v = trim((string)($k['tingkat_pendidikan'] ?? '')); if ($v !== '') $tingkatOptions[$v] = $v; }
                    natcasesort($tingkatOptions);
                    foreach ($tingkatOptions as $v): ?>
                        <option value="<?= esc($v) ?>"><?= esc($v) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-secondary btn-sm w-100" data-filter-reset="#tableKelas">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table id="tableKelas" class="table table-hover data-table">
            <thead class="table-primary">
                <tr><th>No</th><th>ID</th><th>Nama Kelas</th><th>Tingkat</th><th>Wali Ustadz</th><th>Santri</th><th class="text-center">Aksi</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($kelas as $k): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><code><?= esc($k['id_kelas']) ?></code></td>
                    <td><?= esc($k['nama_kelas']) ?></td>
                    <td><?= esc($k['tingkat_pendidikan'] ?? '-') ?></td>
                    <td><?= esc($k['nama_ustadz'] ?? '-') ?></td>
                    <td><?= esc($k['jumlah_santri'] ?? 0) ?></td>
                    <td class="text-center">
                        <a href="<?= base_url('kelas/' . $k['id_kelas'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form action="<?= base_url('kelas/' . $k['id_kelas']) ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
