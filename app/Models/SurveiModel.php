<?php

namespace App\Models;
use CodeIgniter\Model;

class SurveiModel extends Model
{
    protected $table = 'survei';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama',
        'email',
        'pertanyaan1',
        'pertanyaan2',
        'pertanyaan3',
        'pertanyaan4',
        'created_at'
    ];

    /**
     * Ambil semua data survei
     */
    public function getAll()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    /**
     * Cari data berdasarkan nama atau email
     */
    public function search($keyword)
    {
        return $this->like('nama', $keyword)
                    ->orLike('email', $keyword)
                    ->findAll();
    }

    /**
     * Hapus data survei berdasarkan ID
     */
    public function deleteById($id)
    {
        return $this->delete($id);
    }
}
