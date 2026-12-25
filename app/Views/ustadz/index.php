<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-0">Data Ustadz</h4></div>
    <a href="<?= base_url('ustadz/new') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-end" data-filter-scope>
            <div class="col-md-3">
                <label class="form-label mb-1 small text-muted">Jenis Kelamin</label>
                <select class="form-select form-select-sm" data-filter-table="#tableUstadz" data-filter-column="2" data-filter-exact="true">
                    <option value="">Semua</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-secondary btn-sm w-100" data-filter-reset="#tableUstadz">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table id="tableUstadz" class="table table-hover data-table">
            <thead class="table-primary">
                <tr><th>No</th><th>Nama</th><th>L/P</th><th>Alamat</th><th>No. HP</th><th class="text-center">Aksi</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($ustadz as $u): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($u['nama_ustadz']) ?></td>
                    <td><?= $u['jenis_kelamin'] === 'Laki-laki' ? '<span class="badge bg-dark">L</span>' : '<span class="badge bg-secondary">P</span>' ?></td>
                    <td><?= esc($u['alamat']) ?></td>
                    <td><?= esc($u['no_hp']) ?></td>
                    <td class="text-center">
                        <a href="<?= base_url('ustadz/' . $u['id_ustadz'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form action="<?= base_url('ustadz/' . $u['id_ustadz']) ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
