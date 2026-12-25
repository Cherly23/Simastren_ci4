<?php

namespace App\Controllers;

use App\Models\KelasModel;
use App\Models\UstadzModel;

class Kelas extends BaseController
{
    protected KelasModel $model;
    protected UstadzModel $ustadzModel;

    public function __construct()
    {
        $this->model = new KelasModel();
        $this->ustadzModel = new UstadzModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $kelas = $db->table('kelas k')
            ->select('k.*, u.nama_ustadz, COUNT(s.id_santri) as jumlah_santri')
            ->join('ustadz u', 'k.wali_ustadz_id = u.id_ustadz', 'left')
            ->join('santri s', 'k.id_kelas = s.kelas_id AND s.status = 1', 'left')
            ->groupBy('k.id_kelas')
            ->orderBy('k.nama_kelas', 'ASC')
            ->get()->getResultArray();

        return view('kelas/index', [
            'title' => 'Data Kelas',
            'kelas' => $kelas,
        ]);
    }

    public function new()
    {
        return view('kelas/form', [
            'title'  => 'Tambah Kelas',
            'action' => base_url('kelas'),
            'kelas'  => [],
            'ustadz' => $this->ustadzModel->orderBy('nama_ustadz', 'ASC')->findAll(),
        ]);
    }

    private function generateKelasId(): string
    {
        $max = 0;

        foreach ($this->model->select('id_kelas')->findAll() as $row) {
            if (preg_match('/^K(\d+)$/i', (string) $row['id_kelas'], $match)) {
                $max = max($max, (int) $match[1]);
            }
        }

        return 'K' . str_pad((string) ($max + 1), 5, '0', STR_PAD_LEFT);
    }

    public function create()
    {
        $data = $this->request->getPost(['id_kelas', 'nama_kelas', 'tingkat_pendidikan', 'sub_tingkatan', 'wali_ustadz_id']);
        $data['id_kelas'] = strtoupper(trim((string) ($data['id_kelas'] ?? '')));
        $data['id_user'] = session('user_id') ?: null;
        $data['sub_tingkatan'] = $data['sub_tingkatan'] ?: null;
        $data['tingkat_pendidikan'] = $data['tingkat_pendidikan'] ?: null;

        if ($data['id_kelas'] === '') {
            $data['id_kelas'] = $this->generateKelasId();
        }

        if (empty($data['nama_kelas']) || empty($data['wali_ustadz_id'])) {
            return redirect()->back()->withInput()->with('error', 'Nama Kelas dan Wali Ustadz wajib diisi.');
        }
        if ($this->model->find($data['id_kelas'])) {
            return redirect()->back()->withInput()->with('error', 'ID Kelas sudah ada.');
        }

        try {
            $this->model->insert($data);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan kelas. Pastikan ID/nama unik.');
        }
        return redirect()->to('/kelas')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $kelas = $this->model->find($id);
        if (! $kelas) {
            return redirect()->to('/kelas')->with('error', 'Data kelas tidak ditemukan.');
        }
        return view('kelas/form', [
            'title'  => 'Edit Kelas',
            'action' => base_url('kelas/' . $id),
            'kelas'  => $kelas,
            'ustadz' => $this->ustadzModel->orderBy('nama_ustadz', 'ASC')->findAll(),
        ]);
    }

    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/kelas')->with('error', 'Data kelas tidak ditemukan.');
        }

        $data = $this->request->getPost(['nama_kelas', 'tingkat_pendidikan', 'sub_tingkatan', 'wali_ustadz_id']);
        $data['nama_kelas'] = trim((string) ($data['nama_kelas'] ?? ''));
        $data['sub_tingkatan'] = $data['sub_tingkatan'] ?: null;
        $data['tingkat_pendidikan'] = $data['tingkat_pendidikan'] ?: null;

        if ($data['nama_kelas'] === '' || empty($data['wali_ustadz_id'])) {
            return redirect()->back()->withInput()->with('error', 'Nama Kelas dan Wali Ustadz wajib diisi.');
        }
        $dup = $this->model->where('nama_kelas', $data['nama_kelas'])->where('id_kelas !=', $id);
        if ($dup->countAllResults() > 0) {
            return redirect()->back()->withInput()->with('error', 'Nama kelas sudah dipakai kelas lain.');
        }

        try {
            $this->model->update($id, $data);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui kelas.');
        }
        return redirect()->to('/kelas')->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        $db = \Config\Database::connect();
        $jumlahSantri = $db->table('santri')->where('kelas_id', $id)->countAllResults();
        if ($jumlahSantri > 0) {
            return redirect()->to('/kelas')->with('error', 'Kelas tidak bisa dihapus karena masih memiliki ' . $jumlahSantri . ' santri.');
        }

        try {
            if ($this->model->delete($id) === false) {
                return redirect()->to('/kelas')->with('error', 'Kelas tidak bisa dihapus karena masih dipakai jadwal atau data kitab.');
            }
        } catch (\Throwable $e) {
            return redirect()->to('/kelas')->with('error', 'Kelas tidak bisa dihapus karena masih dipakai jadwal atau data kitab.');
        }
        return redirect()->to('/kelas')->with('success', 'Data kelas berhasil dihapus.');
    }
}
