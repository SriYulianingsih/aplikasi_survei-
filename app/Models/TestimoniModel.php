<?php

namespace App\Models;

use CodeIgniter\Model;

class TestimoniModel extends Model
{
    protected $table = 'testimoni';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'pesan', 'created_at'];
    protected $useTimestamps = false; // karena pakai created_at manual

    /**
     * Ambil semua data testimoni (urutan terbaru)
     */
    public function getAll()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    /**
     * Cari testimoni berdasarkan nama atau pesan
     */
    public function searchTestimoni($keyword)
    {
        return $this->like('nama', $keyword)
                    ->orLike('pesan', $keyword)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Hapus testimoni berdasarkan ID
     */
    public function deleteById($id)
    {
        return $this->delete($id);
    }
}
