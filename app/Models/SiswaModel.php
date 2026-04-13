<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nis', 'nama_lengkap', 'jenis_kelamin', 'tanggal_lahir', 'alamat', 'kelas'];
    protected $useTimestamps = true;
}
