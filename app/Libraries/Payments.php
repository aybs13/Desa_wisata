<?php

namespace App\Libraries;

use App\Models\BookingModel;
use Config\Midtrans as MidtransConfig;
use Midtrans\Config as Midtrans;

/** Midtrans set-up and the single place that turns a payment status into a booking status. */
class Payments
{
    public static function configure(): MidtransConfig
    {
        $config = config(MidtransConfig::class);

        Midtrans::$serverKey    = $config->serverKey;
        Midtrans::$isProduction = $config->isProduction;
        Midtrans::$isSanitized  = $config->isSanitized;
        Midtrans::$is3ds        = $config->is3ds;

        return $config;
    }

    /**
     * Applies a Midtrans status to the booking with that order id.
     * Returns 'paid', 'failed', 'pending' or 'mismatch'.
     */
    public static function apply(array $booking, array $status): string
    {
        $state  = $status['transaction_status'] ?? '';
        $fraud  = $status['fraud_status'] ?? 'accept';
        $amount = (int) round((float) ($status['gross_amount'] ?? 0));
        $model  = new BookingModel();

        if ($amount !== (int) $booking['total_harga']) {
            log_message('error', 'Payment amount mismatch for booking ' . $booking['id']);

            return 'mismatch';
        }

        if ($state === 'settlement' || ($state === 'capture' && $fraud === 'accept')) {
            // Only a pending booking moves to paid, so a repeated notification changes nothing.
            $model->builder()
                ->where('id', $booking['id'])
                ->where('status', 'pending')
                ->update(['status' => 'disetujui', 'dibayar_pada' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);

            return 'paid';
        }

        if (in_array($state, ['expire', 'cancel', 'deny', 'failure'], true)) {
            $model->builder()
                ->where('id', $booking['id'])
                ->where('status', 'pending')
                ->update(['status' => 'dibatalkan', 'updated_at' => date('Y-m-d H:i:s')]);

            return 'failed';
        }

        return 'pending';
    }
}
