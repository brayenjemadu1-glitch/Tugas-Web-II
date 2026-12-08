<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profil extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $data = [
            'title' => 'Profil Saya',
            'user'  => $userModel->find(session()->get('user_id'))
        ];
        return view('profil/index', $data);
    }

    public function update()
    {
        $userModel = new UserModel();
        $id = session()->get('user_id');

        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'foto'         => 'permit_empty|is_image[foto]|max_size[foto,2048]|mime_in[foto,image/jpg,image/jpeg,image/png]',
        ];

        if ($this->request->getPost('password')) {
            $rules['password']         = 'min_length[6]';
            $rules['password_confirm'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'id'           => $id,
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
        ];

        if ($this->request->getPost('password')) {
            $updateData['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        // Proses upload foto
        $file = $this->request->getFile('foto');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $userLama = $userModel->find($id);
            if (!empty($userLama->foto) && file_exists('uploads/' . $userLama->foto)) {
                unlink('uploads/' . $userLama->foto);
            }

            $newName = $file->getRandomName();
            $file->move('uploads', $newName);
            $updateData['foto'] = $newName;
            session()->set('foto', $newName);
        }

        $userModel->save($updateData);
        session()->set('nama_lengkap', $this->request->getPost('nama_lengkap'));

        return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui.');
    }
}