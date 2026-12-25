<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="fw-bold mb-0"><i class="bi bi-file-earmark-bar-graph me-2 text-success"></i>Laporan</h4></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card stat-card shadow-sm text-center p-3"><h3 class="fw-bold text-primary"><?= $countSantri ?></h3><small class="text-muted">Total Santri</small></div></div>
    <div class="col-md-3"><div class="card stat-card shadow-sm text-center p-3"><h3 class="fw-bold text-success"><?= $countAktif ?></h3><small class="text-muted">Santri Aktif</small></div></div>
    <div class="col-md-3"><div class="card stat-card shadow-sm text-center p-3"><h3 class="fw-bold" style="color:#15803d"><?= $countLaki ?></h3><small class="text-muted">Laki-laki</small></div></div>
    <div class="col-md-3"><div class="card stat-card shadow-sm text-center p-3"><h3 class="fw-bold text-danger"><?= $countPerempuan ?></h3><small class="text-muted">Perempuan</small></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm" style="border-radius:12px">
            <div class="card-header bg-white border-bottom"><h6 class="fw-bold mb-0">Santri per Kelas</h6></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Kelas</th><th class="text-end">Jumlah</th></tr></thead>
                    <tbody>
                        <?php foreach ($perKelas as $pk): ?>
                        <tr>
                            <td><?= esc($pk['nama_kelas']) ?></td>
                            <td class="text-end"><span class="badge bg-primary"><?= esc($pk['jumlah']) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm" style="border-radius:12px">
            <div class="card-header bg-white border-bottom"><h6 class="fw-bold mb-0">Cetak Laporan</h6></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Kelas</label>
                    <select id="kelasFilter" class="form-select">
                        <option value="">Semua Kelas</option>
                        <?php foreach (($kelasList ?? []) as $k): ?>
                            <option value="<?= esc($k['id_kelas']) ?>"><?= esc($k['nama_kelas']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-muted">Kosongkan untuk mencetak semua kelas.</small>
                </div>
                <div class="d-grid gap-2">
                    <a id="btnPdf" href="<?= base_url('laporan/santri-pdf') ?>" class="btn btn-outline-danger btn-lg"><i class="bi bi-file-pdf me-2"></i>Cetak Laporan Santri (PDF)</a>
                    <a id="btnExcel" href="<?= base_url('laporan/santri-excel') ?>" class="btn btn-outline-success btn-lg"><i class="bi bi-file-excel me-2"></i>Export Laporan Santri (Excel)</a>
                    <a id="btnPrint" href="<?= base_url('laporan/print') ?>" class="btn btn-outline-primary btn-lg"><i class="bi bi-printer me-2"></i>Cetak Seluruh Data</a>
                </div>
                <div class="alert alert-light border mt-3 mb-0 py-2 px-3 small text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Halaman cetak terbuka di tab yang sama. Setelah muncul, klik <strong>Cetak / Simpan PDF</strong>.
                    Bila tidak ada printer, pilih <strong>&ldquo;Save as PDF&rdquo;</strong> atau
                    <strong>&ldquo;Microsoft Print to PDF&rdquo;</strong> pada dialog cetak.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const select = document.getElementById('kelasFilter');
    const pdf = document.getElementById('btnPdf');
    const excel = document.getElementById('btnExcel');
    const printBtn = document.getElementById('btnPrint');
    const base = {
        pdf: "<?= base_url('laporan/santri-pdf') ?>",
        excel: "<?= base_url('laporan/santri-excel') ?>",
        print: "<?= base_url('laporan/print') ?>"
    };
    function update() {
        const v = select.value;
        const qs = v ? ('?kelas_id=' + encodeURIComponent(v)) : '';
        pdf.href = base.pdf + qs;
        excel.href = base.excel + qs;
        printBtn.href = base.print + qs;
    }
    select.addEventListener('change', update);
    update();
})();
</script>
<?= $this->endSection() ?>
