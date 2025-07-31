<?php

namespace App\Models;

use CodeIgniter\Model;

class KuponDiskonModel extends Model
{
    protected $table = 'kupon_diskon';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode', 'tipe', 'nilai', 'tanggal_mulai', 'tanggal_selesai', 'status'
    ];
}
