<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table = 'events';
    protected $primaryKey = 'event_id';
    
    protected $allowedFields = [
        'event_id',
        'title', 
        'description', 
        'banner', 
        'category_id', 
        'location', 
        'start_date', 
        'end_date', 
        'registration_start',
        'registration_end',
        'capacity', 
        'created_by', 
        'updated_by', 
        'is_deleted', 
        'status',
        'harga'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    // Tambahkan property untuk find() method
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
}
