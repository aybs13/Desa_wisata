<?php

namespace App\Models;

use CodeIgniter\Model;

class CouponModel extends Model
{
    protected $table         = 'kupon';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['kode', 'tipe', 'nilai', 'status', 'tanggal_mulai', 'tanggal_selesai'];

    public function findValid(string $kode): ?array
    {
        $today = date('Y-m-d');

        $kode = trim($kode);

        return $this->whereIn('kode', array_unique([$kode, strtoupper($kode)]))
            ->where('status', 'aktif')
            ->where('tanggal_mulai <=', $today)
            ->where('tanggal_selesai >=', $today)
            ->first();
    }

    public static function discount(array $coupon, int $subtotal): int
    {
        $value = $coupon['tipe'] === 'persen'
            ? (int) floor($subtotal * min(100, (int) $coupon['nilai']) / 100)
            : (int) $coupon['nilai'];

        return max(0, min($value, $subtotal));
    }
}
