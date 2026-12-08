<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Tampilkan daftar user
    public function index()
    {
        $data = [
            'title' => 'Manajemen User',
            'users' => $this->userModel->orderBy('id', 'DESC')->findAll(),
        ];

        return view('user/index', $data);
    }

    // Tampilkan form tambah user
    public function create()
    {
        $data = [
            'title' => 'Tambah User Baru',
        ];

        return view('user/create', $data);
    }

    // Simpan user baru
    public function store()
    {
        $rules = [
            'username'     => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'password'     => 'required|min_length[6]',
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'role'         => 'required|in_list[petani,agen,admin]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'username'     => $this->request->getPost('username'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'role'         => $this->request->getPost('role'),
        ]);

        return redirect()->to('/user')->with('success', 'User berhasil ditambahkan.');
    }

    // Tampilkan form edit
    public function edit($id)
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit User',
            'user'  => $user,
        ];

        return view('user/edit', $data);
    }

    // Update user
    public function update($id)
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan.');
        }

        // Validasi (password opsional saat edit)
        $rules = [
            'username'     => "required|min_length[3]|max_length[50]|is_unique[users.username,id,{$id}]",
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'role'         => 'required|in_list[petani,agen,admin]',
        ];

        // Kalau password diisi, validasi juga
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'username'     => $this->request->getPost('username'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'role'         => $this->request->getPost('role'),
        ];

        // Update password kalau diisi
        if ($this->request->getPost('password')) {
            $updateData['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $updateData);

        return redirect()->to('/user')->with('success', 'User berhasil diupdate.');
    }

    // Hapus user
    public function delete($id)
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan.');
        }

        // Cegah hapus diri sendiri
        if ($id == session()->get('user_id')) {
            return redirect()->to('/user')->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $this->userModel->delete($id);

        return redirect()->to('/user')->with('success', 'User berhasil dihapus.');
    }
}