<?php

namespace App\Controllers;

class Backup extends BaseController
{
    public function index()
    {
        // Hanya admin yang boleh akses
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Hanya admin yang bisa melakukan backup.');
        }

        // Path ke mysqldump.exe
        $mysqldump = 'C:\xampp\mysql\bin\mysqldump.exe';
        
        // Konfigurasi database
        $host     = 'localhost';
        $user     = 'root';
        $password = '';
        $database = 'db_panen';

        // Nama file backup (otomatis dengan tanggal & jam)
        $filename = 'backup_db_panen_' . date('Y-m-d_His') . '.sql';
        $filepath = WRITEPATH . 'uploads/' . $filename;

        // Pastikan folder writable/uploads ada
        if (!is_dir(WRITEPATH . 'uploads')) {
            mkdir(WRITEPATH . 'uploads', 0777, true);
        }

        // Perintah mysqldump
        $command = sprintf(
            '"%s" --host=%s --user=%s %s %s > "%s" 2>&1',
            $mysqldump,
            $host,
            $user,
            empty($password) ? '' : '--password=' . $password,
            $database,
            $filepath
        );

        // Jalankan perintah
        exec($command, $output, $return_var);

        if ($return_var !== 0 || !file_exists($filepath) || filesize($filepath) === 0) {
            return redirect()->to('/dashboard')->with('error', 'Gagal membuat backup. Cek konfigurasi MySQL.');
        }

        // Kirim file ke browser untuk diunduh
        return $this->response->download($filepath, null)->setFileName($filename);
    }
}