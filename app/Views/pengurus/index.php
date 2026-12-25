<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-0">Data Pengurus</h4></div>
    <a href="<?= base_url('pengurus/new') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-end" data-filter-scope>
            <div class="col-md-5">
                <label class="form-label mb-1 small text-muted">Jabatan</label>
                <select class="form-select form-select-sm" data-filter-table="#tablePengurus" data-filter-column="2" data-filter-exact="true">
                    <option value="">Semua Jabatan</option>
                    <?php
                    $jabatanOptions = [];
                    foreach ($pengurus as $p) { $v = trim((string)($p['jabatan'] ?? '')); if ($v !== '') $jabatanOptions[$v] = $v; }
                    natcasesort($jabatanOptions);
                    foreach ($jabatanOptions as $v): ?>
                        <option value="<?= esc($v) ?>"><?= esc($v) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-secondary btn-sm w-100" data-filter-reset="#tablePengurus">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table id="tablePengurus" class="table table-hover data-table">
            <thead class="table-primary">
                <tr><th>No</th><th>Nama Ustadz</th><th>Jabatan</th><th class="text-center">Aksi</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($pengurus as $p): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($p['nama_ustadz']) ?></td>
                    <td><?= esc($p['jabatan']) ?></td>
                    <td class="text-center">
                        <a href="<?= base_url('pengurus/' . $p['id_pengurus'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form action="<?= base_url('pengurus/' . $p['id_pengurus']) ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
