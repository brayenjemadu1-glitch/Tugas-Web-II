<?php

namespace App\Controllers;

class Halaman extends BaseController
{
    public function tentang()   { return view('halaman/tentang', ['title' => 'Tentang Kami']); }
    public function produk()    { return view('halaman/produk', ['title' => 'Produk Kami']); }
    public function program()   { return view('halaman/program', ['title' => 'Program Kami']); }
    public function karier()    { return view('halaman/karier', ['title' => 'Karier']); }
    public function berita()    { return view('halaman/berita', ['title' => 'Berita']); }
    public function testimoni() { return view('halaman/testimoni', ['title' => 'Testimoni']); }
}