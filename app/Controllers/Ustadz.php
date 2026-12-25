<?php

namespace App\Controllers;

use App\Models\UstadzModel;

class Ustadz extends BaseController
{
    protected UstadzModel $model;

    public function __construct()
    {
        $this->model = new UstadzModel();
    }

    public function index()
    {
        return view('ustadz/index', [
            'title'  => 'Data Ustadz',
            'ustadz' => $this->model->orderBy('nama_ustadz', 'ASC')->findAll(),
        ]);
    }

    public function new()
    {
        return view('ustadz/form', [
            'title'  => 'Tambah Ustadz',
            'action' => base_url('ustadz'),
            'ustadz' => [],
        ]);
    }

    private function validateUstadz(array $data, ?int $excludeId = null): ?string
    {
        $nama = trim((string) ($data['nama_ustadz'] ?? ''));
        $hp   = trim((string) ($data['no_hp'] ?? ''));

        if ($nama === '' || empty($data['alamat']) || empty($data['jenis_kelamin'])) {
            return 'Nama, alamat, dan jenis kelamin wajib diisi.';
        }

        if (! preg_match("/^[\p{L} .'\-]+$/u", $nama) || ! preg_match('/[\p{L}]/u', $nama)) {
            return 'Nama ustadz hanya boleh berisi huruf, spasi, titik, petik tunggal, atau tanda hubung (tanpa angka/karakter khusus).';
        }

        if ($hp !== '') {
            $normalized = preg_replace('/[\s\-()]/', '', $hp);
            if (! preg_match('/^(\+62|0)[0-9]{9,12}$/', $normalized)) {
                return 'Format nomor telepon tidak valid. Gunakan format 08xxxxxxxxxx atau +62xxxxxxxxxxx (10-15 digit).';
            }
        }

        $builder = $this->model->where('nama_ustadz', $nama);
        if ($excludeId !== null) {
            $builder->where('id_ustadz !=', $excludeId);
        }
        if ($builder->countAllResults() > 0) {
            return 'Ustadz dengan nama tersebut sudah terdaftar.';
        }

        if ($hp !== '') {
            $hpBuilder = $this->model->groupStart()
                ->where('no_hp', $normalized)
                ->orWhere('no_hp', $hp)
                ->groupEnd();
            if ($excludeId !== null) {
                $hpBuilder->where('id_ustadz !=', $excludeId);
            }
            if ($hpBuilder->countAllResults() > 0) {
                return 'Nomor telepon sudah dipakai ustadz lain.';
            }
        }

        return null;
    }

    public function create()
    {
        $data = $this->request->getPost(['nama_ustadz', 'alamat', 'jenis_kelamin', 'no_hp']);
        $data['nama_ustadz'] = trim((string) ($data['nama_ustadz'] ?? ''));
        $data['no_hp'] = preg_replace('/[\s\-()]/', '', trim((string) ($data['no_hp'] ?? '')));

        if ($error = $this->validateUstadz($data)) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        try {
            $this->model->insert($data);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data ustadz.');
        }

        return redirect()->to('/ustadz')->with('success', 'Ustadz berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $ustadz = $this->model->find($id);
        if (! $ustadz) {
            return redirect()->to('/ustadz')->with('error', 'Data ustadz tidak ditemukan.');
        }
        return view('ustadz/form', [
            'title'  => 'Edit Ustadz',
            'action' => base_url('ustadz/' . $id),
            'ustadz' => $ustadz,
        ]);
    }

    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/ustadz')->with('error', 'Data ustadz tidak ditemukan.');
        }

        $data = $this->request->getPost(['nama_ustadz', 'alamat', 'jenis_kelamin', 'no_hp']);
        $data['nama_ustadz'] = trim((string) ($data['nama_ustadz'] ?? ''));
        $data['no_hp'] = preg_replace('/[\s\-()]/', '', trim((string) ($data['no_hp'] ?? '')));

        if ($error = $this->validateUstadz($data, (int) $id)) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        try {
            $this->model->update($id, $data);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data ustadz.');
        }

        return redirect()->to('/ustadz')->with('success', 'Data ustadz berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        try {
            $this->model->delete($id);
        } catch (\Throwable $e) {
            return redirect()->to('/ustadz')->with('error', 'Data ustadz tidak bisa dihapus karena masih dipakai data lain.');
        }
        return redirect()->to('/ustadz')->with('success', 'Data ustadz berhasil dihapus.');
    }
}
