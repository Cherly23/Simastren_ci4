<?php

namespace App\Controllers;

use App\Models\KelasModel;
use App\Models\OrangTuaModel;
use App\Models\SantriModel;
use App\Models\LogSantriModel;

class Santri extends BaseController
{
    protected SantriModel $santriModel;
    protected KelasModel $kelasModel;
    protected OrangTuaModel $ortuModel;
    protected LogSantriModel $logModel;

    public function __construct()
    {
        $this->santriModel = new SantriModel();
        $this->kelasModel  = new KelasModel();
        $this->ortuModel   = new OrangTuaModel();
        $this->logModel    = new LogSantriModel();
    }

    public function index()
    {
        return view('santri/index', [
            'title'  => 'Data Santri',
            'santri' => $this->santriModel->getWithKelas(),
        ]);
    }

    public function new()
    {
        return view('santri/form', [
            'title'  => 'Tambah Santri & Orang Tua',
            'action' => base_url('santri'),
            'santri' => [],
            'ortu'   => [],
            'kelas'  => $this->kelasModel->orderBy('nama_kelas', 'ASC')->findAll(),
        ]);
    }

    private function collectSantriData(): array
    {
        $data = $this->request->getPost([
            'nis', 'nik', 'nama_santri', 'tempat_lahir', 'tanggal_lahir',
            'alamat', 'jenis_kelamin', 'kewarganegaraan', 'wali_santri',
            'no_hp', 'email', 'tanggal_masuk', 'kelas_id', 'kamar', 'status',
        ]);
        // normalisasi nilai kosong: kolom nullable saja yang di-null-kan
        foreach (['nis', 'nik', 'email', 'kelas_id', 'kamar'] as $k) {
            if (isset($data[$k]) && $data[$k] === '') {
                $data[$k] = null;
            }
        }
        // kolom NOT NULL di DB: jaga sebagai string kosong jika kosong
        foreach (['wali_santri', 'no_hp'] as $k) {
            if (! isset($data[$k]) || $data[$k] === null) {
                $data[$k] = '';
            }
        }
        $data['no_hp'] = preg_replace('/[\s\-()]/', '', (string) ($data['no_hp'] ?? ''));
        $data['status'] = $this->request->getPost('status') ? 1 : 0;
        $data['id_user'] = session('user_id') ?: null;
        $data['created_by'] = session('user_id') ?: null;
        return $data;
    }

    private function collectOrtuData(): array
    {
        $data = $this->request->getPost([
            'ayah_nama','ayah_warga_negara','ayah_tempat_lahir','ayah_tanggal_lahir','ayah_pendidikan_terakhir','ayah_pekerjaan','ayah_no_hp','ayah_alamat',
            'ibu_nama','ibu_warga_negara','ibu_tempat_lahir','ibu_tanggal_lahir','ibu_pendidikan_terakhir','ibu_pekerjaan','ibu_no_hp','ibu_alamat',
        ]);
        foreach ($data as $k => $v) {
            if ($v === '') $data[$k] = null;
        }
        return $data;
    }

    private function hasOrtu(array $ortu): bool
    {
        return !empty($ortu['ayah_nama']) || !empty($ortu['ibu_nama']);
    }

    private function validateSantri(array $santri, ?int $excludeId = null): ?string
    {
        foreach (['nis', 'nama_santri', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'jenis_kelamin', 'tanggal_masuk'] as $field) {
            if (empty($santri[$field])) {
                return 'Field wajib santri harus diisi (termasuk NIS).';
            }
        }

        if (! empty($santri['nis'])) {
            $builder = $this->santriModel->where('nis', $santri['nis']);
            if ($excludeId !== null) {
                $builder->where('id_santri !=', $excludeId);
            }
            if ($builder->countAllResults() > 0) {
                return 'NIS sudah dipakai santri lain.';
            }
        }

        if (! empty($santri['nik'])) {
            if (! preg_match('/^\d{16}$/', (string) $santri['nik'])) {
                return 'NIK harus terdiri dari 16 angka.';
            }
            $builder = $this->santriModel->where('nik', $santri['nik']);
            if ($excludeId !== null) {
                $builder->where('id_santri !=', $excludeId);
            }
            if ($builder->countAllResults() > 0) {
                return 'NIK sudah dipakai santri lain.';
            }
        }

        if (! empty($santri['no_hp']) && ! preg_match('/^(\+62|0)[0-9]{9,12}$/', preg_replace('/[\s\-()]/', '', (string) $santri['no_hp']))) {
            return 'Format nomor HP tidak valid. Gunakan format 08xxxxxxxxxx atau +62xxxxxxxxxxx (10-15 digit).';
        }

        if (! empty($santri['email'])) {
            if (! filter_var($santri['email'], FILTER_VALIDATE_EMAIL)) {
                return 'Format email santri tidak valid.';
            }
            $builder = $this->santriModel->where('email', $santri['email']);
            if ($excludeId !== null) {
                $builder->where('id_santri !=', $excludeId);
            }
            if ($builder->countAllResults() > 0) {
                return 'Email sudah dipakai santri lain.';
            }
        }

        return null;
    }

    private function logPerubahan(string $keterangan): void
    {
        $this->logModel->insert([
            'email' => session('email') ?? '-',
            'keterangan' => $keterangan,
        ]);
    }

    public function create()
    {
        $santri = $this->collectSantriData();
        $ortu   = $this->collectOrtuData();

        if ($error = $this->validateSantri($santri)) {
            return redirect()->back()->withInput()->with('error', $error);
        }
        if (! $this->hasOrtu($ortu)) {
            return redirect()->back()->withInput()->with('error', 'Minimal isi nama Ayah atau Ibu.');
        }

        $db = \Config\Database::connect();

        try {
            $db->transBegin();

            $idOrtu = null;
            if ($this->hasOrtu($ortu)) {
                $this->ortuModel->insert($ortu);
                $idOrtu = $this->ortuModel->getInsertID();
            }
            $santri['id_orang_tua'] = $idOrtu;
            $this->santriModel->insert($santri);
            $newId = $this->santriModel->getInsertID();

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data santri. Periksa kembali NIS/email.');
        }

        $this->logPerubahan('Tambah santri: ' . ($santri['nama_santri'] ?? '') . ' (ID: ' . $newId . ')');
        return redirect()->to('/santri')->with('success', 'Data santri dan orang tua berhasil ditambahkan.');
    }

    public function show($id = null)
    {
        $db = \Config\Database::connect();
        $s = $db->table('santri s')
            ->select('s.*, k.nama_kelas, ot.ayah_nama, ot.ayah_warga_negara, ot.ayah_tempat_lahir, ot.ayah_tanggal_lahir, ot.ayah_pendidikan_terakhir, ot.ayah_pekerjaan, ot.ayah_no_hp, ot.ayah_alamat, ot.ibu_nama, ot.ibu_warga_negara, ot.ibu_tempat_lahir, ot.ibu_tanggal_lahir, ot.ibu_pendidikan_terakhir, ot.ibu_pekerjaan, ot.ibu_no_hp, ot.ibu_alamat')
            ->join('kelas k', 's.kelas_id = k.id_kelas', 'left')
            ->join('orang_tua ot', 's.id_orang_tua = ot.id_orang_tua', 'left')
            ->where('s.id_santri', $id)
            ->get()->getRowArray();

        if (! $s) {
            return redirect()->to('/santri')->with('error', 'Santri tidak ditemukan.');
        }

        return view('santri/detail', [
            'title'  => 'Detail Santri',
            'santri' => $s,
        ]);
    }

    public function edit($id = null)
    {
        $santri = $this->santriModel->find($id);
        if (! $santri) {
            return redirect()->to('/santri')->with('error', 'Data santri tidak ditemukan.');
        }
        $ortu = [];
        if (!empty($santri['id_orang_tua'])) {
            $ortu = $this->ortuModel->find($santri['id_orang_tua']) ?? [];
        }

        return view('santri/form', [
            'title'  => 'Edit Santri & Orang Tua',
            'action' => base_url('santri/' . $id),
            'santri' => $santri,
            'ortu'   => $ortu,
            'kelas'  => $this->kelasModel->orderBy('nama_kelas', 'ASC')->findAll(),
        ]);
    }

    public function update($id = null)
    {
        $existing = $this->santriModel->find($id);
        if (! $existing) {
            return redirect()->to('/santri')->with('error', 'Data santri tidak ditemukan.');
        }

        $santri = $this->collectSantriData();
        $ortu   = $this->collectOrtuData();
        // jangan timpa created_by/id_user saat update
        unset($santri['id_user'], $santri['created_by']);

        if ($error = $this->validateSantri($santri, (int) $id)) {
            return redirect()->back()->withInput()->with('error', $error);
        }
        if (! $this->hasOrtu($ortu)) {
            return redirect()->back()->withInput()->with('error', 'Minimal isi nama Ayah atau Ibu.');
        }

        $db = \Config\Database::connect();

        try {
            $db->transBegin();

            $idOrtu = $existing['id_orang_tua'] ?? null;
            if ($this->hasOrtu($ortu)) {
                if ($idOrtu) {
                    $this->ortuModel->update($idOrtu, $ortu);
                } else {
                    $this->ortuModel->insert($ortu);
                    $idOrtu = $this->ortuModel->getInsertID();
                }
            }
            $santri['id_orang_tua'] = $idOrtu;
            $this->santriModel->update($id, $santri);

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data santri. Periksa kembali NIS/email.');
        }

        $this->logPerubahan('Update santri: ' . ($santri['nama_santri'] ?? '') . ' (ID: ' . $id . ')');
        return redirect()->to('/santri')->with('success', 'Data santri dan orang tua berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        $santri = $this->santriModel->find($id);
        if (! $santri) {
            return redirect()->to('/santri')->with('error', 'Data santri tidak ditemukan.');
        }
        $nama   = $santri['nama_santri'] ?? '';
        $idOrtu = $santri['id_orang_tua'] ?? null;

        $db = \Config\Database::connect();

        try {
            $db->transBegin();
            $this->santriModel->delete($id);

            // Hapus data orang tua jika sudah tidak dipakai santri lain.
            if ($idOrtu) {
                $masihDipakai = $this->santriModel->where('id_orang_tua', $idOrtu)->countAllResults();
                if ($masihDipakai === 0) {
                    $this->ortuModel->delete($idOrtu);
                }
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->to('/santri')->with('error', 'Data santri tidak bisa dihapus.');
        }

        $this->logPerubahan('Hapus santri: ' . $nama . ' (ID: ' . $id . ')');
        return redirect()->to('/santri')->with('success', 'Data santri berhasil dihapus.');
    }
}
