<?php

namespace App\Models;

use CodeIgniter\Model;

class KuponModel extends Model
{
    protected $table      = 'kupon';
    protected $primaryKey = 'id';

    protected $allowedFields = ['kode', 'tipe', 'nilai', 'status', 'tanggal_mulai', 'tanggal_selesai'];

    protected $useTimestamps = true;

    /**
     * Cek apakah kupon valid (aktif dan dalam rentang tanggal)
     */
    public function cekKupon($kode)
    {
        $today = date('Y-m-d');

        return $this->where('kode', $kode)
                    ->where('status', 'aktif')
                    ->where('tanggal_mulai <=', $today)
                    ->where('tanggal_selesai >=', $today)
                    ->first();
    }
}
