<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\EkskulModel;

class Ekskul extends BaseController
{
    public function index()
    {
        $model = new EkskulModel(); // Ganti sesuai nama model kamu
        $data['user'] = $model->findAll(); // Ambil semua data dari tabel siswa

        return view('user/Ekskul/index', $data); // Kirim ke view
    }
}
