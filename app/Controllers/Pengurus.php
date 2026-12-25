<?php

namespace App\Controllers;

use App\Models\PengurusModel;
use App\Models\UstadzModel;

class Pengurus extends BaseController
{
    protected PengurusModel $model;

    public function __construct()
    {
        $this->model = new PengurusModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $pengurus = $db->table('pengurus p')
            ->select('p.*, u.nama_ustadz')
            ->join('ustadz u', 'p.id_ustadz = u.id_ustadz')
            ->orderBy('p.jabatan', 'ASC')
            ->get()->getResultArray();

        return view('pengurus/index', ['title' => 'Data Pengurus', 'pengurus' => $pengurus]);
    }

    public function new()
    {
        return view('pengurus/form', [
            'title'    => 'Tambah Pengurus',
            'action'   => base_url('pengurus'),
            'pengurus' => [],
            'ustadz'   => (new UstadzModel())->orderBy('nama_ustadz', 'ASC')->findAll(),
        ]);
    }

    private function validatePengurus(array $data, ?int $excludeId = null): ?string
    {
        $jabatan = trim((string) ($data['jabatan'] ?? ''));

        if (empty($data['id_ustadz']) || $jabatan === '') {
            return 'Ustadz dan jabatan wajib diisi.';
        }

        if (! preg_match("/^[\p{L} .'\-]+$/u", $jabatan) || ! preg_match('/[\p{L}]/u', $jabatan)) {
            return 'Jabatan hanya boleh berisi huruf, spasi, titik, petik tunggal, atau tanda hubung (tanpa angka/karakter khusus).';
        }

        $builder = $this->model->where('id_ustadz', $data['id_ustadz']);
        if ($excludeId !== null) {
            $builder->where('id_pengurus !=', $excludeId);
        }
        if ($builder->countAllResults() > 0) {
            return 'Ustadz tersebut sudah terdaftar sebagai pengurus.';
        }

        return null;
    }

    public function create()
    {
        $data = $this->request->getPost(['id_ustadz', 'jabatan']);
        $data['jabatan'] = trim((string) ($data['jabatan'] ?? ''));
        $data['id_user'] = session('user_id') ?: 1;

        if ($error = $this->validatePengurus($data)) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        try {
            $this->model->insert($data);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data pengurus.');
        }
        return redirect()->to('/pengurus')->with('success', 'Pengurus berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $pengurus = $this->model->find($id);
        if (! $pengurus) {
            return redirect()->to('/pengurus')->with('error', 'Data pengurus tidak ditemukan.');
        }
        return view('pengurus/form', [
            'title'    => 'Edit Pengurus',
            'action'   => base_url('pengurus/' . $id),
            'pengurus' => $pengurus,
            'ustadz'   => (new UstadzModel())->orderBy('nama_ustadz', 'ASC')->findAll(),
        ]);
    }

    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/pengurus')->with('error', 'Data pengurus tidak ditemukan.');
        }

        $data = $this->request->getPost(['id_ustadz', 'jabatan']);
        $data['jabatan'] = trim((string) ($data['jabatan'] ?? ''));

        if ($error = $this->validatePengurus($data, (int) $id)) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        try {
            $this->model->update($id, $data);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data pengurus.');
        }
        return redirect()->to('/pengurus')->with('success', 'Data pengurus berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        try {
            $this->model->delete($id);
        } catch (\Throwable $e) {
            return redirect()->to('/pengurus')->with('error', 'Data pengurus tidak bisa dihapus.');
        }
        return redirect()->to('/pengurus')->with('success', 'Data pengurus berhasil dihapus.');
    }
}
