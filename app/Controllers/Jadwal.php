<?php

namespace App\Controllers;

use App\Models\JadwalModel;
use App\Models\KelasModel;
use App\Models\KitabModel;
use App\Models\UstadzModel;

class Jadwal extends BaseController
{
    private const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    protected JadwalModel $model;

    public function __construct()
    {
        $this->model = new JadwalModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $jadwal = $db->table('jadwal j')
            ->select('j.*, u.nama_ustadz, k.nama_kitab, kl.nama_kelas')
            ->join('ustadz u', 'j.id_ustadz = u.id_ustadz')
            ->join('kitab k', 'j.id_kitab = k.id_kitab')
            ->join('kelas kl', 'j.id_kelas = kl.id_kelas')
            ->orderBy("FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')", '', false)
            ->orderBy('j.jam_mulai', 'ASC')
            ->get()->getResultArray();

        return view('jadwal/index', [
            'title'     => 'Data Jadwal',
            'jadwal'    => $jadwal,
            'kelasList' => (new KelasModel())->orderBy('nama_kelas', 'ASC')->findAll(),
        ]);
    }

    public function print()
    {
        $db = \Config\Database::connect();
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $hari     = trim((string) $this->request->getGet('hari'));
        $kelasId  = trim((string) $this->request->getGet('kelas_id'));

        $builder = $db->table('jadwal j')
            ->select('j.*, u.nama_ustadz, k.nama_kitab, kl.nama_kelas')
            ->join('ustadz u', 'j.id_ustadz = u.id_ustadz', 'left')
            ->join('kitab k', 'j.id_kitab = k.id_kitab', 'left')
            ->join('kelas kl', 'j.id_kelas = kl.id_kelas', 'left');

        if (in_array($hari, $hariList, true)) {
            $builder->where('j.hari', $hari);
        }

        $kelas = null;
        if ($kelasId !== '') {
            $kelas = (new KelasModel())->find($kelasId);
            $builder->where('j.id_kelas', $kelasId);
        }

        $rows = $builder->orderBy('j.jam_mulai', 'ASC')->get()->getResultArray();

        $grouped = array_fill_keys($hariList, []);
        foreach ($rows as $row) {
            if (! isset($grouped[$row['hari']])) {
                $grouped[$row['hari']] = [];
            }
            $grouped[$row['hari']][] = $row;
        }

        if (in_array($hari, $hariList, true)) {
            foreach ($hariList as $h) {
                if ($h !== $hari) {
                    $grouped[$h] = [];
                }
            }
        }

        return view('jadwal/print', [
            'title'       => 'Cetak Jadwal',
            'grouped'     => $grouped,
            'hariList'    => $hariList,
            'hariFilter'  => in_array($hari, $hariList, true) ? $hari : '',
            'kelasFilter' => $kelasId,
            'kelasNama'   => $kelas['nama_kelas'] ?? 'Semua Kelas',
            'kelasList'   => (new KelasModel())->orderBy('nama_kelas', 'ASC')->findAll(),
            'total'       => count($rows),
        ]);
    }

    public function exportExcel()
    {
        $db       = \Config\Database::connect();
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $hari     = trim((string) $this->request->getGet('hari'));
        $kelasId  = trim((string) $this->request->getGet('kelas_id'));

        $builder = $db->table('jadwal j')
            ->select('j.*, u.nama_ustadz, k.nama_kitab, kl.nama_kelas')
            ->join('ustadz u', 'j.id_ustadz = u.id_ustadz', 'left')
            ->join('kitab k', 'j.id_kitab = k.id_kitab', 'left')
            ->join('kelas kl', 'j.id_kelas = kl.id_kelas', 'left');

        if (in_array($hari, $hariList, true)) {
            $builder->where('j.hari', $hari);
        }
        if ($kelasId !== '') {
            $builder->where('j.id_kelas', $kelasId);
        }

        $rows = $builder->orderBy("FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')", '', false)
            ->orderBy('j.jam_mulai', 'ASC')->get()->getResultArray();

        $filename = 'jadwal_pembelajaran_' . date('Y-m-d') . '.xls';
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo "\xEF\xBB\xBF";
        echo '<table border="1">';
        echo '<tr><th colspan="7" style="background:#2d6a4f;color:white;text-align:center;font-size:14px;padding:8px">JADWAL PEMBELAJARAN - SIMASTREN</th></tr>';
        echo '<tr style="background:#2d6a4f;color:white"><th>No</th><th>Hari</th><th>Jam Mulai</th><th>Jam Selesai</th><th>Kelas</th><th>Kitab</th><th>Ustadz</th></tr>';
        $no = 1;
        foreach ($rows as $r) {
            echo '<tr>';
            echo '<td>' . $no++ . '</td>';
            echo '<td>' . esc($r['hari']) . '</td>';
            echo '<td>' . esc(substr((string) $r['jam_mulai'], 0, 5)) . '</td>';
            echo '<td>' . esc(substr((string) $r['jam_selesai'], 0, 5)) . '</td>';
            echo '<td>' . esc($r['nama_kelas']) . '</td>';
            echo '<td>' . esc($r['nama_kitab']) . '</td>';
            echo '<td>' . esc($r['nama_ustadz']) . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        echo '<p>Total: ' . count($rows) . ' jadwal' . ($hari !== '' ? ' | Hari: ' . esc($hari) : '') . '</p>';
        exit;
    }

    private function formData(): array
    {
        return [
            'ustadz' => (new UstadzModel())->orderBy('nama_ustadz', 'ASC')->findAll(),
            'kitab'  => (new KitabModel())->orderBy('nama_kitab', 'ASC')->findAll(),
            'kelas'  => (new KelasModel())->orderBy('nama_kelas', 'ASC')->findAll(),
            'hari'   => self::HARI,
        ];
    }

    private function collectJadwalData(): array
    {
        $data = $this->request->getPost(['hari', 'jam_mulai', 'jam_selesai', 'id_kitab', 'id_ustadz', 'id_kelas']);

        foreach ($data as $key => $value) {
            $data[$key] = trim((string) $value);
        }

        foreach (['jam_mulai', 'jam_selesai'] as $key) {
            if (preg_match('/^(\d{1,2}):(\d{2})(?::\d{2})?$/', $data[$key], $match)) {
                $data[$key] = sprintf('%02d:%02d', (int) $match[1], (int) $match[2]);
            }
        }

        return $data;
    }

    private function validateJadwal(array $data, ?int $excludeId = null): ?string
    {
        foreach (['hari', 'jam_mulai', 'jam_selesai', 'id_kitab', 'id_ustadz', 'id_kelas'] as $field) {
            if ($data[$field] === '') {
                return 'Semua field jadwal wajib diisi.';
            }
        }

        if (! in_array($data['hari'], self::HARI, true)) {
            return 'Hari tidak valid.';
        }

        foreach (['jam_mulai', 'jam_selesai'] as $field) {
            if (! preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $data[$field])) {
                return 'Format jam tidak valid.';
            }
        }

        if ($data['jam_selesai'] <= $data['jam_mulai']) {
            return 'Jam selesai harus lebih besar dari jam mulai.';
        }

        $builder = \Config\Database::connect()->table('jadwal')
            ->select('jam_mulai, jam_selesai')
            ->where('hari', $data['hari'])
            ->where('jam_mulai <', $data['jam_selesai'])
            ->where('jam_selesai >', $data['jam_mulai'])
            ->groupStart()
                ->where('id_kelas', $data['id_kelas'])
                ->orWhere('id_ustadz', $data['id_ustadz'])
            ->groupEnd();

        if ($excludeId !== null) {
            $builder->where('id_jadwal !=', $excludeId);
        }

        $bentrok = $builder->get()->getRowArray();
        if ($bentrok) {
            return 'Jadwal bentrok dengan jadwal lain pada hari ' . $data['hari']
                . ' pukul ' . substr((string) $bentrok['jam_mulai'], 0, 5)
                . '-' . substr((string) $bentrok['jam_selesai'], 0, 5)
                . ' (kelas atau ustadz yang sama).';
        }

        return null;
    }

    public function new()
    {
        return view('jadwal/form', array_merge($this->formData(), [
            'title'  => 'Tambah Jadwal',
            'action' => base_url('jadwal'),
            'jadwal' => [],
        ]));
    }

    public function create()
    {
        $data = $this->collectJadwalData();

        if ($error = $this->validateJadwal($data)) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        try {
            $this->model->insert($data);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan jadwal.');
        }
        return redirect()->to('/jadwal')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $jadwal = $this->model->find($id);
        if (! $jadwal) {
            return redirect()->to('/jadwal')->with('error', 'Data jadwal tidak ditemukan.');
        }
        return view('jadwal/form', array_merge($this->formData(), [
            'title'  => 'Edit Jadwal',
            'action' => base_url('jadwal/' . $id),
            'jadwal' => $jadwal,
        ]));
    }

    public function update($id = null)
    {
        $data = $this->collectJadwalData();

        if ($error = $this->validateJadwal($data, (int) $id)) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        try {
            $this->model->update($id, $data);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui jadwal.');
        }
        return redirect()->to('/jadwal')->with('success', 'Data jadwal berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        try {
            $this->model->delete($id);
        } catch (\Throwable $e) {
            return redirect()->to('/jadwal')->with('error', 'Data jadwal tidak bisa dihapus.');
        }
        return redirect()->to('/jadwal')->with('success', 'Data jadwal berhasil dihapus.');
    }
}
