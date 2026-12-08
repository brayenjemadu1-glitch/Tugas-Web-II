<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Halaman login
    public function login()
    {
        // Kalau sudah login, langsung lempar ke dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login', ['title' => 'Login Sistem Panen Sawit']);
    }

    // Proses login
    public function attemptLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // 1. Cari user berdasarkan username
        $user = $this->userModel->findByUsername($username);

        // 2. Cek user dan verifikasi password
        if (!$user || !password_verify($password, $user->password)) {
            return redirect()->to('/login')->with('error', 'Username atau password salah.');
        }

        // 3. Simpan ke session
        session()->set([
            'user_id'      => $user->id,
            'username'     => $user->username,
            'nama_lengkap' => $user->nama_lengkap,
            'role'         => $user->role,
            'foto'         => $user->foto,
            'logged_in'    => true,
        ]);

        return redirect()->to('/dashboard')->with('success', 'Selamat datang, ' . $user->nama_lengkap);
    }

    // ✅ LOGOUT - redirect ke LANDING PAGE, bukan ke /login
    public function logout()
    {
        // Hapus semua data session login
        session()->remove([
            'user_id',
            'username',
            'nama_lengkap',
            'role',
            'foto',
            'logged_in',
        ]);

        // Hancurkan session sepenuhnya
        session()->destroy();

        // 🔥 Redirect ke landing page
        return redirect()->to('/')->with('success', 'Anda berhasil logout.');
    }
}