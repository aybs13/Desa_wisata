<?php

namespace App\Models;

use CodeIgniter\Model;

class PenyewaanModel extends Model
{
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $table = 'penyewaan';
    protected $allowedFields = [
        'user_id',
        'nama_penyewa',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'unit_id',
        'jam_mulai',
        'jam_selesai',
        'total_harga',
        'kupon_kode', 
        'diskon',
        'alasan_refund',
        'status_refund',      
    ];
}
