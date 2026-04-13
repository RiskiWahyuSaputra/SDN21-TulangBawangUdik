<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaEkskulModel extends Model
{
    protected $table = 'siswa_ekskul';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_siswa', 'id_ekskul'];
    protected $useTimestamps = true;
}
