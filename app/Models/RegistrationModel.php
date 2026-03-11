<?php

namespace App\Models;

use CodeIgniter\Model;

class RegistrationModel extends Model
{
    protected $table      = 'registrations';
    protected $primaryKey = 'registration_id';

    protected $allowedFields = [
        'registration_id',
        'event_id',
        'user_id', 
        'status', 
        'registration_date', 
        'note',
        'verified_by',
        'updated_by',
        'is_deleted'
    ];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Ambil data lengkap pesanan (join mahasiswa & event)
    public function getRegistrations()
    {
        return $this->select('registrations.*, mahasiswa.name as mahasiswa_name, events.title as event_title')
                    ->join('mahasiswa', 'mahasiswa.nim = registrations.user_id')
                    ->join('events', 'events.event_id = registrations.event_id')
                    ->where('registrations.is_deleted', 0)
                    ->orderBy('registration_date', 'DESC')
                    ->findAll();
    }

    // Ambil satu data registrasi
    public function getRegistration($id)
    {
        return $this->where('registration_id', $id)
                    ->where('is_deleted', 0)
                    ->first();
    }

    public function autoNumber()
    {
        $builder = $this->db->table($this->table);
        $builder->select("event_id");
        $builder->orderBy("event_id", "DESC");
        $builder->limit(1);
        return $query = $builder->get();
    }
}
