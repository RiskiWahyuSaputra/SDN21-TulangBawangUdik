<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\NilaiModel;

class Nilai extends BaseController
{
    public function index()
    {
        $model = new NilaiModel();
        $data['user'] = $model->getAllWithSiswa(); // ambil nilai + nama siswa

        return view('user/nilai/index', $data);
    }
}
