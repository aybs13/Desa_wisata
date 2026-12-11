<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Village settings. Override in .env, for example:
 *   wisata.whatsapp = 6281234567890
 */
class Wisata extends BaseConfig
{
    /** Admin WhatsApp number (international format, digits only) for refund requests. */
    public string $whatsapp = '';

    /** Check-in / check-out times shown to guests and stored on each booking. */
    public string $checkIn  = '14:00';
    public string $checkOut = '12:00';

    /** Longest stay that can be booked at once, in nights. */
    public int $maxNights = 14;

    public array $jenis = [
        'tongkonan' => 'Tongkonan',
        'lumbung'   => 'Lumbung (Alang)',
    ];
}
