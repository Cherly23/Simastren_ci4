<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-0">Data Jadwal</h4></div>
    <div class="d-flex gap-2">
        <a id="btnCetakJadwal" href="<?= base_url('jadwal/print') ?>" class="btn btn-outline-dark"><i class="bi bi-printer me-1"></i>Cetak / PDF Jadwal</a>
        <a id="btnExportJadwal" href="<?= base_url('jadwal/export-excel') ?>" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i>Ekspor Excel</a>
        <a href="<?= base_url('jadwal/new') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-end" data-filter-scope>
            <div class="col-md-3">
                <label class="form-label mb-1 small text-muted">Hari</label>
                <select class="form-select form-select-sm" id="filter-hari" data-filter-table="#tableJadwal" data-filter-column="1" data-filter-exact="true">
                    <option value="">Semua Hari</option>
                    <?php foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $h): ?>
                        <option value="<?= esc($h) ?>"><?= esc($h) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1 small text-muted">Kelas</label>
                <select class="form-select form-select-sm" id="filter-kelas" data-filter-table="#tableJadwal" data-filter-column="3" data-filter-exact="true">
                    <option value="">Semua Kelas</option>
                    <?php foreach (($kelasList ?? []) as $k): ?>
                        <option value="<?= esc($k['nama_kelas'], 'attr') ?>" data-id="<?= esc($k['id_kelas'], 'attr') ?>"><?= esc($k['nama_kelas']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label mb-1 small text-muted">Ustadz</label>
                <select class="form-select form-select-sm" data-filter-table="#tableJadwal" data-filter-column="5" data-filter-exact="true">
                    <option value="">Semua Ustadz</option>
                    <?php
                    $ustadzOptions = [];
                    foreach ($jadwal as $j) { $v = trim((string)($j['nama_ustadz'] ?? '')); if ($v !== '') $ustadzOptions[$v] = $v; }
                    natcasesort($ustadzOptions);
                    foreach ($ustadzOptions as $v): ?>
                        <option value="<?= esc($v) ?>"><?= esc($v) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-secondary btn-sm w-100" data-filter-reset="#tableJadwal">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table id="tableJadwal" class="table table-hover data-table">
            <thead class="table-primary">
                <tr><th>No</th><th>Hari</th><th>Jam</th><th>Kelas</th><th>Kitab</th><th>Ustadz</th><th class="text-center">Aksi</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($jadwal as $j): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($j['hari']) ?></td>
                    <td><small><?= esc(substr((string)$j['jam_mulai'], 0, 5)) ?> - <?= esc(substr((string)$j['jam_selesai'], 0, 5)) ?></small></td>
                    <td><?= esc($j['nama_kelas']) ?></td>
                    <td><?= esc($j['nama_kitab']) ?></td>
                    <td><?= esc($j['nama_ustadz']) ?></td>
                    <td class="text-center">
                        <a href="<?= base_url('jadwal/' . $j['id_jadwal'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form action="<?= base_url('jadwal/' . $j['id_jadwal']) ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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

<?= $this->section('scripts') ?>
<script>
$(function () {
    var $hari = $('#filter-hari');
    var $kelas = $('#filter-kelas');
    var $btn = $('#btnCetakJadwal');
    var $btnExcel = $('#btnExportJadwal');
    if (!$hari.length || !$kelas.length || !$btn.length) return;

    var base = "<?= base_url('jadwal/print') ?>";
    var baseExcel = "<?= base_url('jadwal/export-excel') ?>";

    function sync() {
        var params = new URLSearchParams();
        if ($hari.val()) params.set('hari', $hari.val());
        var opt = $kelas.find('option:selected');
        var kelasId = opt.length ? (opt.data('id') || '') : '';
        if (kelasId) params.set('kelas_id', kelasId);
        var qs = params.toString();
        $btn.attr('href', base + (qs ? '?' + qs : ''));
        $btnExcel.attr('href', baseExcel + (qs ? '?' + qs : ''));
    }

    $hari.on('change', sync);
    $kelas.on('change', sync);
    sync();
});
</script>
<?= $this->endSection() ?>
