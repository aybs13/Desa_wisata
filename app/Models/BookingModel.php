<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'penyewaan';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id', 'unit_id', 'nama_penyewa', 'tanggal_mulai', 'tanggal_selesai', 'jam_mulai', 'jam_selesai',
        'total_harga', 'kupon_kode', 'diskon', 'status', 'alasan_refund', 'status_refund', 'order_id', 'dibayar_pada',
    ];

    /** Statuses that hold a unit for their dates. */
    public const ACTIVE = ['pending', 'disetujui'];

    public function withUnit(): self
    {
        return $this->select('penyewaan.*, unit.nama_unit, unit.jenis, unit.gambar')
            ->join('unit', 'unit.id = penyewaan.unit_id', 'left');
    }

    /**
     * True when the unit is already booked for any night in [$start, $end).
     * Check-out day can be someone else's check-in day.
     */
    public function overlaps(int $unitId, string $start, string $end, ?int $ignoreId = null): bool
    {
        $builder = $this->builder()
            ->where('unit_id', $unitId)
            ->whereIn('status', self::ACTIVE)
            ->where('tanggal_mulai <', $end)
            ->where('tanggal_selesai >', $start);

        if ($ignoreId !== null) {
            $builder->where('id !=', $ignoreId);
        }

        return $builder->countAllResults() > 0;
    }
}
