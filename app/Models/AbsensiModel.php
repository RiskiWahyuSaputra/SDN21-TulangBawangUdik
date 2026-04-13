<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table = 'absensi';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_siswa', 'tanggal', 'status'];
    protected $useTimestamps = true;

    public function getAllWithSiswa()
    {
        return $this->select('absensi.*, siswa.nama_lengkap')
                    ->join('siswa', 'siswa.id = absensi.id_siswa')
                    ->findAll();
    }
}
