<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-info-circle me-2 text-success"></i>Tentang</h4>
        <small class="text-muted">SIMASTREN &mdash; Pondok Pesantren Al Huda Bonggah</small>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Tentang SIMASTREN</h5>
                <p class="mb-2">
                    <strong>SIMASTREN</strong> (Sistem Informasi Manajemen Santri) adalah aplikasi berbasis web
                    untuk membantu pengurus pondok mengelola data santri, ustadz, pengurus, kelas, kitab,
                    dan jadwal kegiatan belajar mengajar secara terpusat.
                </p>
                <p class="mb-3">
                    Aplikasi ini juga menyediakan laporan data santri yang dapat dicetak, disimpan sebagai PDF,
                    maupun diekspor ke Excel, serta mencatat riwayat login dan perubahan data santri.
                </p>

                <h6 class="fw-bold text-uppercase small text-muted mb-2">Fitur Utama</h6>
                <div class="row g-2">
                    <div class="col-md-6"><i class="bi bi-check-circle-fill text-success me-2"></i>Data Santri &amp; Orang Tua</div>
                    <div class="col-md-6"><i class="bi bi-check-circle-fill text-success me-2"></i>Data Ustadz &amp; Pengurus</div>
                    <div class="col-md-6"><i class="bi bi-check-circle-fill text-success me-2"></i>Kelas &amp; Kitab</div>
                    <div class="col-md-6"><i class="bi bi-check-circle-fill text-success me-2"></i>Jadwal Kegiatan Belajar</div>
                    <div class="col-md-6"><i class="bi bi-check-circle-fill text-success me-2"></i>Cetak Jadwal &amp; Laporan</div>
                    <div class="col-md-6"><i class="bi bi-check-circle-fill text-success me-2"></i>Export Laporan Excel</div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Profil Pondok Pesantren Al Huda Bonggah</h5>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <tbody>
                            <tr>
                                <th class="text-muted fw-normal" style="width:180px">Nama Pondok</th>
                                <td class="fw-semibold">Pondok Pesantren Al Huda Bonggah</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Alamat</th>
                                <td>Ds. Bonggah, Kec. Ploso, Kab. Nganjuk, Jawa Timur</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Jenis Pondok</th>
                                <td>Pondok Pesantren Salafiyah</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">Program</th>
                                <td>Madrasah Diniyah, Tahfidz Al-Qur&rsquo;an, Kajian Kitab Kuning</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius:12px">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Visi &amp; Misi</h5>
                <h6 class="fw-semibold">Visi</h6>
                <p>
                    Terwujudnya santri yang beriman, bertakwa, berakhlak mulia, dan menguasai ilmu agama
                    serta mampu mengamalkannya di tengah masyarakat.
                </p>
                <h6 class="fw-semibold">Misi</h6>
                <ol class="mb-0 ps-3">
                    <li>Menyelenggarakan pendidikan agama yang berlandaskan Al-Qur&rsquo;an dan Sunnah.</li>
                    <li>Membina akhlak dan adab santri dalam kehidupan sehari-hari.</li>
                    <li>Mengajarkan kitab kuning secara bertahap dan terarah sesuai tingkatan kelas.</li>
                    <li>Menumbuhkan kemandirian, kedisiplinan, dan tanggung jawab santri.</li>
                    <li>Membangun tata kelola pondok yang tertib, transparan, dan berbasis data.</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4 text-center" style="border-radius:12px">
            <div class="card-body p-4">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center"
                     style="width:88px;height:88px;border-radius:50%;background:#e8f3ec;color:#1a7a3a;font-size:34px">
                    <i class="bi bi-book-half"></i>
                </div>
                <h5 class="fw-bold mb-1">SIMASTREN</h5>
                <p class="text-muted small mb-0">Sistem Informasi Manajemen Santri</p>
                <p class="text-muted small mb-0">Pondok Pesantren Al Huda Bonggah</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Kontak &amp; Alamat</h6>
                <p class="mb-2 small"><i class="bi bi-geo-alt me-2 text-success"></i>Ds. Bonggah, Kec. Ploso, Kab. Nganjuk, Jawa Timur</p>
                <p class="mb-2 small"><i class="bi bi-envelope me-2 text-success"></i>Informasi lebih lanjut dapat disampaikan melalui pengurus pondok.</p>
                <p class="mb-0 small"><i class="bi bi-clock me-2 text-success"></i>Jam layanan administrasi: 08.00 &ndash; 16.00 WIB</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius:12px">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Informasi Aplikasi</h6>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Nama</span><span class="fw-semibold">SIMASTREN</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Versi</span><span class="fw-semibold">1.0</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Framework</span><span class="fw-semibold">CodeIgniter 4</span>
                </div>
                <div class="d-flex justify-content-between small">
                    <span class="text-muted">Tahun</span><span class="fw-semibold"><?= date('Y') ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
