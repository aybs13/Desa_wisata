<?php

namespace App\Models;

use CodeIgniter\Model;

class UnitModel extends Model
{
    protected $table      = 'unit';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'nama_unit',
        'deskripsi',
        'harga',
        'jenis',
        'status',
        'gambar'
    ];
}
