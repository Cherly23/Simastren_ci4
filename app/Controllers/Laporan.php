<?php

namespace App\Controllers;

use App\Models\KelasModel;

class Laporan extends BaseController
{
    private function stats(): array
    {
        $db = \Config\Database::connect();
        return [
            'countSantri'    => $db->table('santri')->countAllResults(),
            'countAktif'     => $db->table('santri')->where('status', 1)->countAllResults(),
            'countLaki'      => $db->table('santri')->where('jenis_kelamin', 'Laki-laki')->countAllResults(),
            'countPerempuan' => $db->table('santri')->where('jenis_kelamin', 'Perempuan')->countAllResults(),
            'perKelas'       => $db->table('kelas k')
                ->select('k.id_kelas, k.nama_kelas, COUNT(s.id_santri) as jumlah')
                ->join('santri s', 'k.id_kelas = s.kelas_id AND s.status = 1', 'left')
                ->groupBy('k.id_kelas')
                ->orderBy('k.nama_kelas', 'ASC')
                ->get()->getResultArray(),
        ];
    }

    private function santriAktif(?string $kelasId = null): array
    {
        $db = \Config\Database::connect();
        $builder = $db->table('santri s')
            ->select('s.*, k.nama_kelas')
            ->join('kelas k', 's.kelas_id = k.id_kelas', 'left')
            ->where('s.status', 1);
        if (! empty($kelasId)) {
            $builder->where('s.kelas_id', $kelasId);
        }
        return $builder
            ->orderBy('k.nama_kelas', 'ASC')
            ->orderBy('s.nama_santri', 'ASC')
            ->get()->getResultArray();
    }

    private function namaKelas(?string $kelasId): string
    {
        if (empty($kelasId)) {
            return 'Semua Kelas';
        }
        $kelas = (new KelasModel())->find($kelasId);
        return $kelas['nama_kelas'] ?? 'Semua Kelas';
    }

    public function index()
    {
        return view('laporan/index', array_merge($this->stats(), [
            'title'     => 'Laporan',
            'kelasList' => (new KelasModel())->orderBy('nama_kelas', 'ASC')->findAll(),
        ]));
    }

    public function santriPdf()
    {
        $kelasId = $this->request->getGet('kelas_id');
        return view('laporan/santri_pdf', [
            'title'     => 'Laporan Santri PDF',
            'santri'    => $this->santriAktif($kelasId),
            'kelasNama' => $this->namaKelas($kelasId),
        ]);
    }

    public function print()
    {
        $kelasId = $this->request->getGet('kelas_id');
        return view('laporan/print', [
            'title'     => 'Cetak Laporan Santri',
            'santri'    => $this->santriAktif($kelasId),
            'kelasNama' => $this->namaKelas($kelasId),
        ]);
    }

    public function santriExcel()
    {
        $kelasId = $this->request->getGet('kelas_id');
        $santri  = $this->santriAktif($kelasId);
        $kelasNama = $this->namaKelas($kelasId);
        $filename = 'laporan_santri_' . date('Y-m-d') . '.xls';

        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo "\xEF\xBB\xBF"; // UTF-8 BOM for Excel
        echo '<table border="1">';
        echo '<tr><th colspan="10" style="background:#1a7a3a;color:white;text-align:center;font-size:14px;padding:8px">LAPORAN DATA SANTRI - MANAJEMEN PESANTREN (' . esc($kelasNama) . ')</th></tr>';
        echo '<tr style="background:#1a7a3a;color:white"><th>No</th><th>NIS</th><th>Nama</th><th>L/P</th><th>Tempat Lahir</th><th>Tgl Lahir</th><th>Alamat</th><th>No. HP</th><th>Email</th><th>Kelas</th></tr>';
        $no = 1;
        foreach ($santri as $s) {
            echo '<tr>';
            echo '<td>' . $no++ . '</td>';
            echo '<td>' . esc($s['nis'] ?? '-') . '</td>';
            echo '<td>' . esc($s['nama_santri']) . '</td>';
            echo '<td>' . (($s['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'L' : 'P') . '</td>';
            echo '<td>' . esc($s['tempat_lahir'] ?? '-') . '</td>';
            echo '<td>' . esc($s['tanggal_lahir'] ?? '-') . '</td>';
            echo '<td>' . esc($s['alamat'] ?? '-') . '</td>';
            echo '<td>' . esc($s['no_hp'] ?? '-') . '</td>';
            echo '<td>' . esc($s['email'] ?? '-') . '</td>';
            echo '<td>' . esc($s['nama_kelas'] ?? '-') . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        echo '<p>Total: ' . count($santri) . ' santri aktif (' . esc($kelasNama) . ')</p>';
        exit;
    }
}
