<?php
$bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$tanggalCetak = date('j') . ' ' . $bulan[(int) date('n')] . ' ' . date('Y');
$jam = static function ($value): string {
    $value = trim((string) $value);
    return $value === '' ? '-' : substr($value, 0, 5);
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Jadwal - SIMASTREN</title>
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
            max-width: 900px;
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
        .subjudul {
            text-align: center;
            font-size: 12px;
            color: #444;
            margin: 0 0 18px;
        }
        .hari {
            margin-bottom: 16px;
            page-break-inside: avoid;
        }
        .hari h3 {
            margin: 0 0 6px;
            font-size: 14px;
            background: #e8f3ec;
            border-left: 4px solid #2d6a4f;
            padding: 5px 8px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #333;
            padding: 5px 7px;
            vertical-align: top;
            font-size: 12px;
        }
        th {
            background: #2d6a4f;
            color: #fff;
            text-align: center;
            font-weight: bold;
        }
        td.center { text-align: center; }
        td.jam { width: 110px; white-space: nowrap; text-align: center; }
        .empty {
            text-align: center;
            font-style: italic;
            color: #777;
            padding: 14px;
            border: 1px dashed #999;
        }
        .tanda-tangan {
            margin-top: 32px;
            display: flex;
            justify-content: flex-end;
        }
        .tanda-tangan div {
            text-align: center;
            min-width: 220px;
            font-size: 12px;
        }
        .tanda-tangan .ruang {
            height: 64px;
        }
        .catatan {
            margin-top: 18px;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 8px;
        }
        .toolbar {
            max-width: 900px;
            margin: 0 auto 14px;
            background: #fff;
            border: 1px solid #ddd;
            padding: 12px 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 12px;
            font-family: Arial, sans-serif;
            font-size: 13px;
        }
        .toolbar .field { display: flex; flex-direction: column; gap: 4px; }
        .toolbar label { font-size: 11px; color: #555; text-transform: uppercase; letter-spacing: 0.4px; }
        .toolbar select {
            padding: 6px 8px;
            border: 1px solid #bbb;
            border-radius: 4px;
            font-size: 13px;
            min-width: 160px;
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
            max-width: 900px;
            margin: 0 auto 14px;
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #555;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .sheet { border: none; max-width: none; padding: 0; }
            .toolbar, .petunjuk { display: none !important; }
            @page { size: A4 portrait; margin: 14mm; }
            th { -webkit-print-color-adjust: exact; print-color-adjust: exact; background: #e5e5e5 !important; color: #000 !important; }
        }
    </style>
</head>
<body>
    <form class="toolbar" method="get" action="<?= base_url('jadwal/print') ?>">
        <div class="field">
            <label for="hari">Hari</label>
            <select name="hari" id="hari">
                <option value="">Semua Hari</option>
                <?php foreach ($hariList as $h): ?>
                    <option value="<?= esc($h, 'attr') ?>" <?= $hariFilter === $h ? 'selected' : '' ?>><?= esc($h) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="kelas_id">Kelas</label>
            <select name="kelas_id" id="kelas_id">
                <option value="">Semua Kelas</option>
                <?php foreach ($kelasList as $k): ?>
                    <option value="<?= esc($k['id_kelas'], 'attr') ?>" <?= (string) $kelasFilter === (string) $k['id_kelas'] ? 'selected' : '' ?>><?= esc($k['nama_kelas']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="actions">
            <button type="submit" class="btn btn-cetak">Tampilkan</button>
            <button type="button" class="btn btn-cetak" onclick="window.print()">Cetak / Simpan PDF</button>
            <a id="btnExcelPrint" href="<?= base_url('jadwal/export-excel') ?>" class="btn btn-cetak">Ekspor Excel</a>
            <a href="<?= base_url('jadwal') ?>" class="btn btn-kembali">Kembali</a>
        </div>
    </form>
    <script>
    (function () {
        var hari = document.getElementById('hari');
        var kelas = document.getElementById('kelas_id');
        var btn = document.getElementById('btnExcelPrint');
        function sync() {
            var p = new URLSearchParams();
            if (hari.value) p.set('hari', hari.value);
            if (kelas.value) p.set('kelas_id', kelas.value);
            var qs = p.toString();
            btn.href = "<?= base_url('jadwal/export-excel') ?>" + (qs ? '?' + qs : '');
        }
        hari.addEventListener('change', sync);
        kelas.addEventListener('change', sync);
        sync();
    })();
    </script>
    <p class="petunjuk">
        Petunjuk: jika tidak ada printer, pada dialog cetak pilih tujuan <strong>&ldquo;Save as PDF&rdquo;</strong> atau
        <strong>&ldquo;Microsoft Print to PDF&rdquo;</strong>, lalu klik Cetak. Bisa juga tekan <strong>Ctrl + P</strong>.
    </p>

    <div class="sheet">
        <h2 class="judul">Jadwal Kegiatan Belajar Mengajar</h2>
        <p class="subjudul">
            <?= $hariFilter !== '' ? 'Hari: ' . esc($hariFilter) . ' | ' : '' ?>Kelas: <?= esc($kelasNama) ?>
        </p>

        <?php if ((int) $total === 0): ?>
            <div class="empty">Belum ada data jadwal untuk filter yang dipilih.</div>
        <?php else: ?>
            <?php foreach ($hariList as $h): ?>
                <?php if (empty($grouped[$h])): ?>
                    <?php continue; ?>
                <?php endif; ?>
                <div class="hari">
                    <h3><?= esc($h) ?></h3>
                    <table>
                        <thead>
                            <tr>
                                <th style="width:36px">No</th>
                                <th style="width:110px">Jam</th>
                                <th>Kelas</th>
                                <th>Kitab</th>
                                <th>Ustadz</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($grouped[$h] as $row): ?>
                                <tr>
                                    <td class="center"><?= $no++ ?></td>
                                    <td class="jam"><?= esc($jam($row['jam_mulai'] ?? '')) ?> - <?= esc($jam($row['jam_selesai'] ?? '')) ?></td>
                                    <td><?= esc($row['nama_kelas'] ?? '-') ?></td>
                                    <td><?= esc($row['nama_kitab'] ?? '-') ?></td>
                                    <td><?= esc($row['nama_ustadz'] ?? '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="tanda-tangan">
            <div>
                <p>Nganjuk, <?= esc($tanggalCetak) ?></p>
                <p>Pengasuh Pondok,</p>
                <div class="ruang"></div>
                <p>(...................................)</p>
            </div>
        </div>

        <p class="catatan">
            Dicetak pada <?= esc(date('d/m/Y H:i')) ?> | Total: <?= esc((string) $total) ?> jadwal |
            Kelas: <?= esc($kelasNama) ?><?= $hariFilter !== '' ? ' | Hari: ' . esc($hariFilter) : '' ?>
        </p>
    </div>
</body>
</html>
