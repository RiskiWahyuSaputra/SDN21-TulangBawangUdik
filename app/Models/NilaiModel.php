<?php

namespace App\Models;

use CodeIgniter\Model;

class NilaiModel extends Model
{
    protected $table = 'nilai';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_siswa', 'mata_pelajaran', 'semester', 'nilai', 'tahun_ajaran'];
    protected $useTimestamps = true;

    public function getAllWithSiswa()
    {
        return $this->select('nilai.*, siswa.nama_lengkap, siswa.nis')
                    ->join('siswa', 'siswa.id = nilai.id_siswa')
                    ->findAll();
    }
}
