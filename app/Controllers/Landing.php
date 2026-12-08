<?php
namespace App\Controllers;

class Landing extends BaseController
{
    public function index()
    {
        // ✅ Perbaikan: 'isLoggedIn' diubah menjadi 'logged_in'
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('landing/index', ['title' => 'Selamat Datang']);
    }
}