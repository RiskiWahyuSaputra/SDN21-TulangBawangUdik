<?php

namespace App\Controllers\Admin;

use App\Models\NilaiModel;
use App\Models\SiswaModel;
use App\Controllers\BaseController;

class Nilai extends BaseController
{
    public function index()
    {
        $model = new NilaiModel();
        $data['nilai'] = $model->getAllWithSiswa(); // pastikan method ini ada di model
        return view('nilai/index', $data);
    }

    public function create()
    {
        $siswaModel = new SiswaModel();
        $data['siswa'] = $siswaModel->findAll();
        return view('nilai/create', $data);
    }

    public function store()
    {
        $model = new NilaiModel();

        $data = [
            'id_siswa' => $this->request->getPost('id_siswa'),
            'mata_pelajaran' => $this->request->getPost('mata_pelajaran'),
            'semester' => $this->request->getPost('semester'),
            'tahun_ajaran' => $this->request->getPost('tahun_ajaran'),
            'nilai' => $this->request->getPost('nilai'),
        ];

        $model->save($data);
        return redirect()->to('/admin/nilai');
    }

    public function edit($id)
    {
        $model = new NilaiModel();
        $siswaModel = new SiswaModel();
        $data['siswa'] = $siswaModel->findAll();
        $data['nilai'] = $model->find($id);

        return view('nilai/edit', $data);
    }

    public function update($id)
    {
        $model = new NilaiModel();
        $data = [
            'id_siswa' => $this->request->getPost('id_siswa'),
            'mata_pelajaran' => $this->request->getPost('mata_pelajaran'),
            'semester' => $this->request->getPost('semester'),
            'tahun_ajaran' => $this->request->getPost('tahun_ajaran'),
            'nilai' => $this->request->getPost('nilai'),
        ];
        $model->update($id, $data);
        return redirect()->to('/admin/nilai');
    }

    public function delete($id)
    {
        $model = new NilaiModel();
        $model->delete($id);
        return redirect()->to('/admin/nilai');
    }
}
