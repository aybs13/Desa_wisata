<?php

namespace App\Libraries;

class Midtrans
{
    public function __construct()
    {
        \Midtrans\Config::$serverKey = 'SB-Mid-server-PT8RpIyNjtmfxJzBUqt2_Kuv';
        \Midtrans\Config::$isProduction = false; // sandbox mode
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
    }
}
