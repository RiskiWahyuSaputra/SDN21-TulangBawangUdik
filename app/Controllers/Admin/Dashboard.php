<?php

namespace App\Controllers\Admin;

use App\Models\SiswaModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $user = session()->get('user');

        if (!$user) {
            return redirect()->to('/login');
        }

        if ($user['role'] == 'siswa') {
            $siswaModel = new SiswaModel();
            $siswa = $siswaModel->find($user['siswa_id']);
            return view('dashboard/siswa', ['siswa' => $siswa]);
        }

        return view('dashboard/admin');
    }
}
