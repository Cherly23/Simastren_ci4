<?php

namespace App\Controllers;

use App\Models\LogLoginModel;
use App\Models\UserModel;

class Auth extends BaseController
{
    private const MAX_FAILED_LOGIN = 5;
    private const LOCK_MINUTES      = 15;

    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/');
        }

        $error = '';
        $email = '';

        if (strtolower($this->request->getMethod()) === 'post') {
            $email    = trim((string) $this->request->getPost('email'));
            $password = (string) $this->request->getPost('password');
            $logModel = new LogLoginModel();

            if ($email === '' || $password === '') {
                $error = 'Email dan password harus diisi.';
            } else {
                $since = date('Y-m-d H:i:s', strtotime('-' . self::LOCK_MINUTES . ' minutes'));
                $gagalBeruntun = $logModel->where('email', $email)
                    ->where('status_login', 'Gagal')
                    ->where('waktu_login >=', $since)
                    ->countAllResults();

                if ($gagalBeruntun >= self::MAX_FAILED_LOGIN) {
                    $error = 'Akun diblokir sementara karena ' . self::MAX_FAILED_LOGIN
                        . ' kali gagal login. Silakan coba lagi setelah ' . self::LOCK_MINUTES . ' menit.';
                } else {
                    $userModel = new UserModel();
                    $user = $userModel->where('email', $email)->first();

                    if ($user && password_verify($password, $user['password'])) {
                        if ((int) $user['status'] !== 1) {
                            $error = 'Akun Anda tidak aktif.';
                        } else {
                            session()->regenerate();
                            session()->set([
                                'user_id'    => $user['id_user'],
                                'username'   => $user['username'],
                                'email'      => $user['email'],
                                'role'       => $user['role'],
                                'login_time' => time(),
                            ]);

                            $logModel->insert([
                                'email'        => $email,
                                'status_login' => 'Sukses',
                            ]);

                            return redirect()->to('/')->with('success', 'Selamat datang, ' . $user['username'] . '!');
                        }
                    } else {
                        $logModel->insert([
                            'email'        => $email,
                            'status_login' => 'Gagal',
                        ]);
                        $gagalBeruntun++;
                        $error = 'Email atau password salah.';

                        if ($gagalBeruntun >= self::MAX_FAILED_LOGIN) {
                            $error .= ' Akun diblokir sementara selama ' . self::LOCK_MINUTES
                                . ' menit karena ' . self::MAX_FAILED_LOGIN . ' kali gagal login.';
                        }
                    }
                }
            }
        }

        return view('auth/login', [
            'title' => 'Login',
            'error' => $error,
            'email' => $email,
        ]);
    }

    public function register()
    {
        return redirect()->to('login')->with('error', 'Pendaftaran akun ditutup. Akun baru hanya dibuat oleh Admin melalui menu User.');
    }

    public function logout()
    {
        $email = session('email');
        if ($email) {
            (new LogLoginModel())->insert([
                'email'        => $email,
                'status_login' => 'Logout',
            ]);
        }
        session()->destroy();
        return redirect()->to('/login');
    }
}
