<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
function v($val, $fallback = '-') {
    return ($val === null || $val === '') ? $fallback : $val;
}
function tgl($date) {
    if (empty($date) || $date === '0000-00-00') return '-';
    $bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $t = strtotime($date);
    return date('j', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}
$s = $santri;
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0"><?= esc($s['nama_santri']) ?></h4>
        <small class="text-muted">Detail data santri</small>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('santri/' . $s['id_santri'] . '/edit') ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="<?= base_url('santri') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header bg-white"><strong><i class="bi bi-person me-2"></i>Data Santri</strong></div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><small class="text-muted d-block">NIS</small><span><?= esc(v($s['nis'])) ?></span></div>
            <div class="col-md-4"><small class="text-muted d-block">NIK</small><span><?= esc(v($s['nik'])) ?></span></div>
            <div class="col-md-4"><small class="text-muted d-block">Status</small>
                <?= (int)($s['status'] ?? 1) === 1 ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' ?>
            </div>
            <div class="col-md-4"><small class="text-muted d-block">Nama Lengkap</small><span><?= esc($s['nama_santri']) ?></span></div>
            <div class="col-md-4"><small class="text-muted d-block">Jenis Kelamin</small><span><?= esc(v($s['jenis_kelamin'])) ?></span></div>
            <div class="col-md-4"><small class="text-muted d-block">Kewarganegaraan</small><span><?= esc(v($s['kewarganegaraan'])) ?></span></div>
            <div class="col-md-4"><small class="text-muted d-block">Tempat, Tanggal Lahir</small><span><?= esc(v($s['tempat_lahir'])) ?>, <?= esc(tgl($s['tanggal_lahir'])) ?></span></div>
            <div class="col-md-4"><small class="text-muted d-block">Tanggal Masuk</small><span><?= esc(tgl($s['tanggal_masuk'])) ?></span></div>
            <div class="col-md-4"><small class="text-muted d-block">Kelas</small><span><?= esc(v($s['nama_kelas'])) ?></span></div>
            <div class="col-md-4"><small class="text-muted d-block">Kamar</small><span><?= esc(v($s['kamar'])) ?></span></div>
            <div class="col-md-4"><small class="text-muted d-block">No. HP</small><span><?= esc(v($s['no_hp'])) ?></span></div>
            <div class="col-md-4"><small class="text-muted d-block">Email</small><span><?= esc(v($s['email'])) ?></span></div>
            <div class="col-md-12"><small class="text-muted d-block">Alamat</small><span><?= esc(v($s['alamat'])) ?></span></div>
            <div class="col-md-4"><small class="text-muted d-block">Wali Santri</small><span><?= esc(v($s['wali_santri'])) ?></span></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white"><strong><i class="bi bi-person-standing me-2"></i>Data Ayah</strong></div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-12"><small class="text-muted d-block">Nama</small><span><?= esc(v($s['ayah_nama'])) ?></span></div>
                    <div class="col-6"><small class="text-muted d-block">Warga Negara</small><span><?= esc(v($s['ayah_warga_negara'])) ?></span></div>
                    <div class="col-6"><small class="text-muted d-block">Pendidikan Terakhir</small><span><?= esc(v($s['ayah_pendidikan_terakhir'])) ?></span></div>
                    <div class="col-6"><small class="text-muted d-block">Tempat Lahir</small><span><?= esc(v($s['ayah_tempat_lahir'])) ?></span></div>
                    <div class="col-6"><small class="text-muted d-block">Tanggal Lahir</small><span><?= esc(tgl($s['ayah_tanggal_lahir'])) ?></span></div>
                    <div class="col-6"><small class="text-muted d-block">Pekerjaan</small><span><?= esc(v($s['ayah_pekerjaan'])) ?></span></div>
                    <div class="col-6"><small class="text-muted d-block">No. HP</small><span><?= esc(v($s['ayah_no_hp'])) ?></span></div>
                    <div class="col-12"><small class="text-muted d-block">Alamat</small><span><?= esc(v($s['ayah_alamat'])) ?></span></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white"><strong><i class="bi bi-person-standing-dress me-2"></i>Data Ibu</strong></div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-12"><small class="text-muted d-block">Nama</small><span><?= esc(v($s['ibu_nama'])) ?></span></div>
                    <div class="col-6"><small class="text-muted d-block">Warga Negara</small><span><?= esc(v($s['ibu_warga_negara'])) ?></span></div>
                    <div class="col-6"><small class="text-muted d-block">Pendidikan Terakhir</small><span><?= esc(v($s['ibu_pendidikan_terakhir'])) ?></span></div>
                    <div class="col-6"><small class="text-muted d-block">Tempat Lahir</small><span><?= esc(v($s['ibu_tempat_lahir'])) ?></span></div>
                    <div class="col-6"><small class="text-muted d-block">Tanggal Lahir</small><span><?= esc(tgl($s['ibu_tanggal_lahir'])) ?></span></div>
                    <div class="col-6"><small class="text-muted d-block">Pekerjaan</small><span><?= esc(v($s['ibu_pekerjaan'])) ?></span></div>
                    <div class="col-6"><small class="text-muted d-block">No. HP</small><span><?= esc(v($s['ibu_no_hp'])) ?></span></div>
                    <div class="col-12"><small class="text-muted d-block">Alamat</small><span><?= esc(v($s['ibu_alamat'])) ?></span></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
