<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Midtrans keys are read from .env, never committed:
 *
 *   midtrans.serverKey    = SB-Mid-server-xxxx
 *   midtrans.clientKey    = SB-Mid-client-xxxx
 *   midtrans.isProduction = false
 */
class Midtrans extends BaseConfig
{
    public string $serverKey   = '';
    public string $clientKey   = '';
    public bool $isProduction  = false;
    public bool $isSanitized   = true;
    public bool $is3ds         = true;

    public function snapJsUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }
}
