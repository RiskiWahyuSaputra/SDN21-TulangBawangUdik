<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\SiswaModel;

class Siswa extends BaseController
{
    public function index()
    {
        $model = new SiswaModel(); // Ganti sesuai nama model kamu
        $data['user'] = $model->findAll(); // Ambil semua data dari tabel siswa

        return view('user/siswa/index', $data); // Kirim ke view
        
    }
}
