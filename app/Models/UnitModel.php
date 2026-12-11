<?php

namespace App\Models;

use CodeIgniter\Model;

class UnitModel extends Model
{
    protected $table         = 'unit';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama_unit', 'deskripsi', 'harga', 'jenis', 'status', 'gambar'];

    public function available(): array
    {
        return $this->where('status', 'tersedia')->orderBy('jenis', 'DESC')->orderBy('nama_unit')->findAll();
    }

    /** Lowest nightly price per type, e.g. ['tongkonan' => 650000, 'lumbung' => 250000]. */
    public function startingPrices(): array
    {
        $rows = $this->select('jenis, MIN(harga) AS harga')->where('status', 'tersedia')->groupBy('jenis')->findAll();

        return array_column($rows, 'harga', 'jenis');
    }
}
