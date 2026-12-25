<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-0">Data Kitab</h4></div>
    <a href="<?= base_url('kitab/new') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-end" data-filter-scope>
            <div class="col-md-4">
                <label class="form-label mb-1 small text-muted">Filter Kelas</label>
                <select class="form-select form-select-sm" data-filter-table="#tableKitab" data-filter-column="4" data-filter-exact="true">
                    <option value="">Semua Kelas</option>
                    <?php
                    $kelasOptions = [];
                    foreach ($kitab as $k) {
                        $namaKelas = trim((string) ($k['nama_kelas'] ?? ''));
                        if ($namaKelas !== '') $kelasOptions[$namaKelas] = $namaKelas;
                    }
                    natcasesort($kelasOptions);
                    foreach ($kelasOptions as $namaKelas): ?>
                        <option value="<?= esc($namaKelas) ?>"><?= esc($namaKelas) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label mb-1 small text-muted">Ustadz Pengampu</label>
                <select class="form-select form-select-sm" data-filter-table="#tableKitab" data-filter-column="3" data-filter-exact="true">
                    <option value="">Semua Ustadz</option>
                    <?php
                    $ustadzOptions = [];
                    foreach ($kitab as $k) {
                        $namaUstadz = trim((string) ($k['nama_ustadz'] ?? ''));
                        if ($namaUstadz !== '') $ustadzOptions[$namaUstadz] = $namaUstadz;
                    }
                    natcasesort($ustadzOptions);
                    foreach ($ustadzOptions as $namaUstadz): ?>
                        <option value="<?= esc($namaUstadz) ?>"><?= esc($namaUstadz) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-secondary btn-sm w-100" data-filter-reset="#tableKitab">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table id="tableKitab" class="table table-hover data-table">
            <thead class="table-primary">
                <tr><th>No</th><th>Nama Kitab</th><th>Kategori</th><th>Ustadz</th><th>Kelas</th><th class="text-center">Aksi</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($kitab as $k): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($k['nama_kitab']) ?></td>
                    <td><?= esc($k['kategori_kitab'] ?? '-') ?></td>
                    <td><?= esc($k['nama_ustadz'] ?? '-') ?></td>
                    <td><?= esc($k['nama_kelas'] ?? '-') ?></td>
                    <td class="text-center">
                        <a href="<?= base_url('kitab/' . $k['id_kitab'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form action="<?= base_url('kitab/' . $k['id_kitab']) ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
