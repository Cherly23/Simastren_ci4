<?php
function tgl($date) {
    if (empty($date) || $date === '0000-00-00') return '-';
    $bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $t = strtotime($date);
    if (!$t) return $date;
    return date('j', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}
$kelasNama = $kelasNama ?? 'Semua Kelas';
$bulanIndo = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$tanggalCetak = date('j') . ' ' . $bulanIndo[(int) date('n')] . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Santri - SIMASTREN</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: "Times New Roman", Georgia, serif;
            color: #111;
            margin: 0;
            padding: 24px;
            font-size: 13px;
            background: #f5f5f5;
        }
        .sheet {
            max-width: 1100px;
            margin: 0 auto;
            background: #fff;
            padding: 28px 32px;
            border: 1px solid #ddd;
        }
        h2.judul {
            text-align: center;
            font-size: 17px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 4px;
            text-decoration: underline;
        }
        .subjudul { text-align: center; font-size: 12px; color: #444; margin: 0 0 18px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 5px 7px; vertical-align: top; font-size: 12px; }
        th { background: #2d6a4f; color: #fff; text-align: center; font-weight: bold; }
        tbody tr:nth-child(even) { background: #f2f7f4; }
        td.center { text-align: center; }
        .tanda-tangan { margin-top: 32px; display: flex; justify-content: flex-end; }
        .tanda-tangan div { text-align: center; min-width: 220px; font-size: 12px; }
        .tanda-tangan .ruang { height: 64px; }
        .catatan { margin-top: 18px; font-size: 10px; color: #666; border-top: 1px solid #ccc; padding-top: 8px; }
        .toolbar {
            max-width: 1100px;
            margin: 0 auto 14px;
            background: #fff;
            border: 1px solid #ddd;
            padding: 12px 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            font-family: Arial, sans-serif;
            font-size: 13px;
        }
        .toolbar .actions { display: flex; gap: 8px; margin-left: auto; }
        .btn {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
            line-height: 1.2;
        }
        .btn-cetak { background: #2d6a4f; color: #fff; }
        .btn-cetak:hover { background: #14622e; }
        .btn-kembali { background: #6c757d; color: #fff; }
        .btn-kembali:hover { background: #5a6268; }
        .petunjuk {
            max-width: 1100px;
            margin: 0 auto 14px;
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #555;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .sheet { border: none; max-width: none; padding: 0; }
            .toolbar, .petunjuk { display: none !important; }
            @page { size: A4 landscape; margin: 12mm; }
            th { -webkit-print-color-adjust: exact; print-color-adjust: exact; background: #e5e5e5 !important; color: #000 !important; }
            tbody tr:nth-child(even) { background: #f2f7f4 !important; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <strong>Laporan Santri Aktif</strong>
        <div class="actions">
            <button type="button" class="btn btn-cetak" onclick="window.print()">Cetak / Simpan PDF</button>
            <a href="<?= base_url('laporan') ?>" class="btn btn-kembali">Kembali</a>
        </div>
    </div>
    <p class="petunjuk">
        Petunjuk: jika tidak ada printer, pada dialog cetak pilih tujuan <strong>&ldquo;Save as PDF&rdquo;</strong> atau
        <strong>&ldquo;Microsoft Print to PDF&rdquo;</strong>, lalu klik Cetak. Bisa juga tekan <strong>Ctrl + P</strong>.
    </p>

    <div class="sheet">
        <h2 class="judul">Laporan Data Santri Aktif</h2>
        <p class="subjudul">Kelas: <?= esc($kelasNama) ?> | Dicetak: <?= esc($tanggalCetak) ?></p>

        <table>
            <thead>
                <tr>
                    <th style="width:36px">No</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th style="width:40px">L/P</th>
                    <th>Tempat, Tgl Lahir</th>
                    <th>Kelas</th>
                    <th>Alamat</th>
                    <th>No. HP</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($santri as $s): ?>
                <tr>
                    <td class="center"><?= $no++ ?></td>
                    <td><?= esc($s['nis'] ?? '-') ?></td>
                    <td><?= esc($s['nama_santri']) ?></td>
                    <td class="center"><?= ($s['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'L' : 'P' ?></td>
                    <td><?= esc($s['tempat_lahir'] ?? '-') ?>, <?= esc(tgl($s['tanggal_lahir'] ?? '')) ?></td>
                    <td><?= esc($s['nama_kelas'] ?? '-') ?></td>
                    <td><?= esc($s['alamat'] ?? '-') ?></td>
                    <td><?= esc($s['no_hp'] ?? '-') ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($santri)): ?>
                <tr><td colspan="8" class="center">Tidak ada data santri aktif.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="tanda-tangan">
            <div>
                <p>Nganjuk, <?= esc($tanggalCetak) ?></p>
                <p>Pengasuh Pondok,</p>
                <div class="ruang"></div>
                <p>(...................................)</p>
            </div>
        </div>

        <p class="catatan">
            Dicetak pada <?= esc(date('d/m/Y H:i')) ?> | Total: <?= count($santri) ?> santri aktif | Kelas: <?= esc($kelasNama) ?>
        </p>
    </div>
</body>
</html>
