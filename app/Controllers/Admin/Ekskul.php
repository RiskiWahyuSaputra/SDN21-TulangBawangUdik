<?php

namespace App\Controllers\Admin;

use App\Models\EkskulModel;
use App\Models\SiswaModel;
use App\Models\SiswaEkskulModel;
use App\Controllers\BaseController;

class Ekskul extends BaseController
{
    public function index()
    {
        $model = new EkskulModel();
        $data['ekskul'] = $model->findAll();
        return view('ekskul/index', $data);
    }

    public function create()
    {
        return view('ekskul/create');
    }

    public function store()
    {
        $model = new EkskulModel();

        $data = [
            'nama_ekskul' => $this->request->getPost('nama_ekskul'),
            'pembina'     => $this->request->getPost('pembina'),
        ];

        $model->save($data);
        return redirect()->to('/admin/ekskul');
    }

    public function edit($id)
    {
        $model = new EkskulModel();
        $data['ekskul'] = $model->find($id);
        return view('ekskul/edit', $data);
    }

    public function update($id)
    {
        $model = new EkskulModel();

        $data = [
            'nama_ekskul' => $this->request->getPost('nama_ekskul'),
            'pembina'     => $this->request->getPost('pembina'),
        ];

        $model->update($id, $data);
        return redirect()->to('/admin/ekskul');
    }

    public function delete($id)
    {
        $model = new EkskulModel();
        $model->delete($id);
        return redirect()->to('/admin/ekskul');
    }

public function assignForm($id)
{
    $siswaModel = new SiswaModel();
    $data['ekskul_id'] = $id;
    $data['siswa'] = $siswaModel->findAll();

    return view('ekskul/assign', $data);
}


public function detail($id)
{
    $ekskulModel = new EkskulModel();
    $db = \Config\Database::connect();

    $data['ekskul'] = $ekskulModel->find($id);

    $builder = $db->table('siswa_ekskul');
    $builder->select('siswa.id, siswa.nama_lengkap, siswa.nis');
    $builder->join('siswa', 'siswa.id = siswa_ekskul.id_siswa');
    $builder->where('siswa_ekskul.id_ekskul', $id);
    $data['siswa_terdaftar'] = $builder->get()->getResultArray();

    return view('ekskul/detail', $data);
}



public function assign()
{
    $model = new SiswaEkskulModel();

    $id_siswa = $this->request->getPost('id_siswa');
    $id_ekskul = $this->request->getPost('id_ekskul');

    // Cek apakah relasi sudah ada
    $exists = $model->where('id_siswa', $id_siswa)->where('id_ekskul', $id_ekskul)->first();

    if ($exists) {
        session()->setFlashdata('error', 'Siswa sudah terdaftar di ekskul ini.');
        return redirect()->back();
    }

    $model->save([
        'id_siswa' => $id_siswa,
        'id_ekskul' => $id_ekskul,
    ]);

    session()->setFlashdata('success', 'Siswa berhasil ditambahkan ke ekskul.');
    return redirect()->to('/admin/ekskul');
}
}
