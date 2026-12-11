<?php

namespace App\Controllers;

use App\Libraries\Payments;
use App\Models\BookingModel;

/**
 * Midtrans HTTP notification. Set the Payment Notification URL in the Midtrans
 * dashboard to https://<your-domain>/payment/notify.
 */
class Payment extends BaseController
{
    public function notify()
    {
        $config = Payments::configure();
        $body   = $this->request->getJSON(true) ?? [];

        $expected = hash('sha512', ($body['order_id'] ?? '') . ($body['status_code'] ?? '') . ($body['gross_amount'] ?? '') . $config->serverKey);

        if ($config->serverKey === '' || ! hash_equals($expected, (string) ($body['signature_key'] ?? ''))) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'invalid signature']);
        }

        $booking = (new BookingModel())->where('order_id', (string) $body['order_id'])->first();

        if ($booking !== null) {
            Payments::apply($booking, $body);
        }

        return $this->response->setJSON(['message' => 'ok']);
    }
}
