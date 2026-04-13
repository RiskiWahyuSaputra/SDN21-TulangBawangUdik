<?php

namespace App\Controllers\Admin;

use App\Models\AbsensiModel;
use App\Models\SiswaModel;
use App\Controllers\BaseController;

class Absensi extends BaseController
{
    public function index()
    {
        $model = new AbsensiModel();
        $data['absensi'] = $model->getAllWithSiswa();
        return view('absensi/index', $data);
    }

    public function create()
    {
        $siswaModel = new SiswaModel();
        $data['siswa'] = $siswaModel->findAll();
        return view('absensi/create', $data);
    }

    public function store()
    {
        $data = [
            'id_siswa' => $this->request->getPost('id_siswa'),
            'tanggal'  => $this->request->getPost('tanggal'),
            'status'   => $this->request->getPost('status')
        ];

        if (empty($data['id_siswa']) || empty($data['tanggal']) || empty($data['status'])) {
            return redirect()->back()->with('error', 'Semua kolom harus diisi.');
        }

        $model = new AbsensiModel();
        $model->save($data);

        return redirect()->to('/admin/absensi')->with('success', 'Data absensi berhasil disimpan.');
    }

    public function delete($id)
    {
        $model = new AbsensiModel();
        $model->delete($id);
        return redirect()->to('/admin/absensi')->with('success', 'Data absensi berhasil dihapus.');
    }
}
