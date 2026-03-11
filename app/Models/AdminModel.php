<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table      = 'admin';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id', 'name', 'email', 'password', 'phone', 'role', 'is_deleted'];
}
