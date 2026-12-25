<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-0">Data Santri</h4></div>
    <a href="<?= base_url('santri/new') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-end" data-filter-scope>
            <div class="col-md-4">
                <label class="form-label mb-1 small text-muted">Filter Kelas</label>
                <select class="form-select form-select-sm" data-filter-table="#tableSantri" data-filter-column="4" data-filter-exact="true">
                    <option value="">Semua Kelas</option>
                    <?php
                    $kelasOptions = [];
                    foreach ($santri as $s) {
                        $namaKelas = trim((string) ($s['nama_kelas'] ?? ''));
                        if ($namaKelas !== '') $kelasOptions[$namaKelas] = $namaKelas;
                    }
                    natcasesort($kelasOptions);
                    foreach ($kelasOptions as $namaKelas): ?>
                        <option value="<?= esc($namaKelas) ?>"><?= esc($namaKelas) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1 small text-muted">Jenis Kelamin</label>
                <select class="form-select form-select-sm" data-filter-table="#tableSantri" data-filter-column="3" data-filter-exact="true">
                    <option value="">Semua</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1 small text-muted">Status</label>
                <select class="form-select form-select-sm" data-filter-table="#tableSantri" data-filter-column="6" data-filter-exact="true">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-secondary btn-sm w-100" data-filter-reset="#tableSantri">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table id="tableSantri" class="table table-hover data-table">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama Santri</th>
                    <th>L/P</th>
                    <th>Kelas</th>
                    <th>No. HP</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($santri as $s): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><code><?= esc($s['nis'] ?? '-') ?></code></td>
                    <td><?= esc($s['nama_santri']) ?></td>
                    <td><?= $s['jenis_kelamin'] === 'Laki-laki' ? '<span class="badge bg-dark">L</span>' : '<span class="badge bg-secondary">P</span>' ?></td>
                    <td><?= esc($s['nama_kelas'] ?? '-') ?></td>
                    <td><?= esc($s['no_hp'] ?? '-') ?></td>
                    <td><?= (int) ($s['status'] ?? 1) === 1 ? '<span class="badge bg-success badge-status">Aktif</span>' : '<span class="badge bg-secondary badge-status">Nonaktif</span>' ?></td>
                    <td class="text-center">
                        <a href="<?= base_url('santri/' . $s['id_santri']) ?>" class="btn btn-sm btn-outline-primary" title="Detail"><i class="bi bi-eye"></i></a>
                        <a href="<?= base_url('santri/' . $s['id_santri'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form action="<?= base_url('santri/' . $s['id_santri']) ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
