<?php

namespace App\Libraries;

use App\Models\BookingModel;
use App\Models\CouponModel;
use App\Models\UnitModel;
use Config\Wisata;
use DateTimeImmutable;

/**
 * Prices a stay on the server. The booking form shows the same numbers live,
 * but only this calculation is ever saved or charged.
 */
class Quote
{
    public ?array $unit   = null;
    public ?array $coupon = null;
    public int $nights    = 0;
    public int $subtotal  = 0;
    public int $discount  = 0;
    public int $total     = 0;
    public bool $available = false;

    /** Human-readable problems, empty when the stay can be booked. */
    public array $errors = [];
    public ?string $couponMessage = null;

    public static function make(int $unitId, string $start, string $end, string $couponCode = ''): self
    {
        $q      = new self();
        $config = config(Wisata::class);

        $q->unit = (new UnitModel())->find($unitId);
        if ($q->unit === null || $q->unit['status'] !== 'tersedia') {
            $q->errors[] = 'Unit tidak ditemukan atau sedang tidak disewakan.';

            return $q;
        }

        $from = DateTimeImmutable::createFromFormat('!Y-m-d', $start);
        $to   = DateTimeImmutable::createFromFormat('!Y-m-d', $end);

        if (! $from || ! $to || $from->format('Y-m-d') !== $start || $to->format('Y-m-d') !== $end) {
            $q->errors[] = 'Tanggal tidak valid.';

            return $q;
        }

        if ($from < new DateTimeImmutable('today')) {
            $q->errors[] = 'Tanggal check-in sudah lewat.';
        }

        $q->nights = (int) $from->diff($to)->format('%r%a');

        if ($q->nights < 1) {
            $q->errors[] = 'Check-out minimal 1 malam setelah check-in.';
        } elseif ($q->nights > $config->maxNights) {
            $q->errors[] = 'Maksimal ' . $config->maxNights . ' malam per pemesanan.';
        }

        if ($q->errors !== []) {
            return $q;
        }

        $q->subtotal = $q->nights * (int) $q->unit['harga'];

        if (trim($couponCode) !== '') {
            $q->coupon = (new CouponModel())->findValid($couponCode);

            if ($q->coupon === null) {
                $q->couponMessage = 'Kupon tidak berlaku.';
            } else {
                $q->discount      = CouponModel::discount($q->coupon, $q->subtotal);
                $q->couponMessage = 'Kupon ' . $q->coupon['kode'] . ' dipakai: hemat ' . rupiah($q->discount) . '.';
            }
        }

        $q->total     = $q->subtotal - $q->discount;
        $q->available = ! (new BookingModel())->overlaps($unitId, $start, $end);

        if (! $q->available) {
            $q->errors[] = 'Unit ini sudah dipesan pada sebagian tanggal tersebut. Pilih tanggal atau unit lain.';
        }

        return $q;
    }

    public function ok(): bool
    {
        return $this->errors === [];
    }

    public function toArray(): array
    {
        return [
            'ok'             => $this->ok(),
            'errors'         => $this->errors,
            'nights'         => $this->nights,
            'price'          => $this->unit ? (int) $this->unit['harga'] : 0,
            'subtotal'       => $this->subtotal,
            'discount'       => $this->discount,
            'total'          => $this->total,
            'coupon_message' => $this->couponMessage,
            'coupon_ok'      => $this->coupon !== null,
        ];
    }
}
