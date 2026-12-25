<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    protected UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    private function isAdmin(): bool
    {
        return strtolower((string) session('role')) === 'admin';
    }

    private function adminOnly()
    {
        if (! $this->isAdmin()) {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }
        return null;
    }

    public function index()
    {
        if ($resp = $this->adminOnly()) return $resp;
        return view('user/index', [
            'title' => 'User Management',
            'users' => $this->model->orderBy('username', 'ASC')->findAll(),
        ]);
    }

    public function new()
    {
        if ($resp = $this->adminOnly()) return $resp;
        return view('user/form', [
            'title'  => 'Tambah User',
            'action' => base_url('user'),
            'user'   => [],
        ]);
    }

    public function create()
    {
        if ($resp = $this->adminOnly()) return $resp;
        $data = $this->request->getPost(['username', 'email', 'password', 'role', 'status']);
        $password = (string) ($data['password'] ?? '');
        if (trim((string) $data['username']) === '' || trim((string) $data['email']) === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username, email, dan password wajib diisi.');
        }
        $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        $data['status'] = (int) ($data['status'] ?? 1);

        try {
            $this->model->insert($data);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan user. Username/email mungkin sudah dipakai.');
        }
        return redirect()->to('/user')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        $isAdmin = $this->isAdmin();
        $isSelf  = (string) $id === (string) session('user_id');
        if (! $isAdmin && ! $isSelf) {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $user = $this->model->find($id);
        if (! $user) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan.');
        }
        return view('user/form', [
            'title'   => 'Edit User',
            'action'  => base_url('user/' . $id),
            'user'    => $user,
            'canEditRole' => $isAdmin,
        ]);
    }

    public function update($id = null)
    {
        $isAdmin = $this->isAdmin();
        $isSelf  = (string) $id === (string) session('user_id');
        if (! $isAdmin && ! $isSelf) {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $existing = $this->model->find($id);
        if (! $existing) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan.');
        }

        $data = $this->request->getPost(['username', 'email', 'role', 'status']);
        $password = (string) $this->request->getPost('password');

        if (trim((string) $data['username']) === '' || trim((string) $data['email']) === '') {
            return redirect()->back()->withInput()->with('error', 'Username dan email wajib diisi.');
        }

        if ($password !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($isAdmin) {
            $data['status'] = (int) ($data['status'] ?? 1);
        } else {
            // non-admin tidak boleh ubah role/status
            $data['role'] = $existing['role'];
            $data['status'] = $existing['status'];
        }

        try {
            $this->model->update($id, $data);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui user. Username/email mungkin sudah dipakai.');
        }

        // refresh session jika edit diri sendiri
        if ($isSelf) {
            session()->set([
                'username' => $data['username'],
                'email'    => $data['email'],
                'role'     => $data['role'],
            ]);
        }

        return redirect()->to($isAdmin ? '/user' : '/')->with('success', 'User berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        if ($resp = $this->adminOnly()) return $resp;
        if ((string) $id === (string) session('user_id')) {
            return redirect()->to('/user')->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        try {
            if ($this->model->delete($id) === false) {
                return redirect()->to('/user')->with('error', 'User tidak bisa dihapus karena masih dipakai data pengurus.');
            }
        } catch (\Throwable $e) {
            return redirect()->to('/user')->with('error', 'User tidak bisa dihapus karena masih dipakai data pengurus.');
        }

        return redirect()->to('/user')->with('success', 'User berhasil dihapus.');
    }
}
