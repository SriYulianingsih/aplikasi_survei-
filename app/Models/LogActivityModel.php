<?php

namespace App\Models;

use CodeIgniter\Model;

class LogActivityModel extends Model
{
    protected $table = 'log_activity';
    protected $primaryKey = 'id';
    protected $allowedFields = ['admin_id', 'aktivitas', 'created_at'];
    protected $useTimestamps = false; 
}
