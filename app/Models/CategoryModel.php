<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'category_id';
    protected $allowedFields = ['category_id', 'name', 'description', 'is_active', 'is_deleted'];

    public function autoNumber()
    {
        $builder = $this->db->table($this->table);
        $builder->select("category_id");
        $builder->orderBy("category_id", "DESC");
        $builder->limit(1);
        return $query = $builder->get();
    }
}
