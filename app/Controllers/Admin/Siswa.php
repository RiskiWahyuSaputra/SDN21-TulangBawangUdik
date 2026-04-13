<?php

namespace App\Controllers\Admin;

use App\Models\SiswaModel;
use App\Controllers\BaseController;

class Siswa extends BaseController
{
    public function index()
    {
        $model = new SiswaModel();
        $data['siswa'] = $model->findAll();
        return view('siswa/index', $data); 
    }
    

    public function create()
    {
        return view('siswa/create');
    }

    public function store()
    {
        $model = new SiswaModel();
        $data = [
            'nis' => $this->request->getPost('nis'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'alamat' => $this->request->getPost('alamat'),
            'kelas' => $this->request->getPost('kelas'),
        ];
        $model->save($data);
        return redirect()->to('/admin/siswa');
    }

    public function edit($id)
    {
        $model = new SiswaModel();
        $data['siswa'] = $model->find($id);
        return view('siswa/edit', $data);
    }

    public function update($id)
    {
        $model = new SiswaModel();
        $data = [
            'nis' => $this->request->getPost('nis'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'alamat' => $this->request->getPost('alamat'),
            'kelas' => $this->request->getPost('kelas'),
        ];
        $model->update($id, $data);
        return redirect()->to('/admin/siswa');
    }

    public function delete($id)
    {
        $model = new SiswaModel();
        $model->delete($id);
        return redirect()->to('/admin/siswa');
    }
}
