<?php

namespace App\Controllers;

use App\Models\KelasModel;
use App\Models\KitabModel;
use App\Models\UstadzModel;

class Kitab extends BaseController
{
    protected KitabModel $model;

    public function __construct()
    {
        $this->model = new KitabModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $kitab = $db->table('kitab k')
            ->select('k.*, u.nama_ustadz, kl.nama_kelas')
            ->join('ustadz u', 'k.ustadz_id = u.id_ustadz', 'left')
            ->join('kelas kl', 'k.kelas_id = kl.id_kelas', 'left')
            ->orderBy('k.nama_kitab', 'ASC')
            ->get()->getResultArray();

        return view('kitab/index', ['title' => 'Data Kitab', 'kitab' => $kitab]);
    }

    public function new()
    {
        return view('kitab/form', [
            'title'  => 'Tambah Kitab',
            'action' => base_url('kitab'),
            'kitab'  => [],
            'ustadz' => (new UstadzModel())->orderBy('nama_ustadz', 'ASC')->findAll(),
            'kelas'  => (new KelasModel())->orderBy('nama_kelas', 'ASC')->findAll(),
        ]);
    }

    private function validateKitab(array $data, ?int $excludeId = null): ?string
    {
        $nama = trim((string) ($data['nama_kitab'] ?? ''));
        if ($nama === '' || empty($data['ustadz_id'])) {
            return 'Nama kitab dan ustadz pengampu wajib diisi.';
        }

        $builder = $this->model->where('nama_kitab', $nama);
        if ($excludeId !== null) {
            $builder->where('id_kitab !=', $excludeId);
        }
        if ($builder->countAllResults() > 0) {
            return 'Nama kitab sudah terdaftar. Gunakan nama yang berbeda.';
        }

        return null;
    }

    public function create()
    {
        $data = $this->request->getPost(['nama_kitab', 'kategori_kitab', 'ustadz_id', 'kelas_id']);
        $data['nama_kitab'] = trim((string) ($data['nama_kitab'] ?? ''));
        $data['id_user'] = session('user_id') ?: null;
        $data['kategori_kitab'] = $data['kategori_kitab'] ?: null;
        $data['kelas_id'] = $data['kelas_id'] ?: null;

        if ($error = $this->validateKitab($data)) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        try {
            $this->model->insert($data);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data kitab.');
        }
        return redirect()->to('/kitab')->with('success', 'Kitab berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $kitab = $this->model->find($id);
        if (! $kitab) {
            return redirect()->to('/kitab')->with('error', 'Data kitab tidak ditemukan.');
        }
        return view('kitab/form', [
            'title'  => 'Edit Kitab',
            'action' => base_url('kitab/' . $id),
            'kitab'  => $kitab,
            'ustadz' => (new UstadzModel())->orderBy('nama_ustadz', 'ASC')->findAll(),
            'kelas'  => (new KelasModel())->orderBy('nama_kelas', 'ASC')->findAll(),
        ]);
    }

    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/kitab')->with('error', 'Data kitab tidak ditemukan.');
        }

        $data = $this->request->getPost(['nama_kitab', 'kategori_kitab', 'ustadz_id', 'kelas_id']);
        $data['nama_kitab'] = trim((string) ($data['nama_kitab'] ?? ''));
        $data['kategori_kitab'] = $data['kategori_kitab'] ?: null;
        $data['kelas_id'] = $data['kelas_id'] ?: null;

        if ($error = $this->validateKitab($data, (int) $id)) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        try {
            $this->model->update($id, $data);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data kitab.');
        }
        return redirect()->to('/kitab')->with('success', 'Data kitab berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        try {
            $this->model->delete($id);
        } catch (\Throwable $e) {
            return redirect()->to('/kitab')->with('error', 'Data kitab tidak bisa dihapus karena masih dipakai data lain.');
        }
        return redirect()->to('/kitab')->with('success', 'Data kitab berhasil dihapus.');
    }
}
