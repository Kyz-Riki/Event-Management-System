<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table      = 'mahasiswa';
    protected $primaryKey = 'nim';
    protected $allowedFields = ['nim', 'name', 'email', 'password', 'phone', 'jurusan', 'is_deleted'];
}
