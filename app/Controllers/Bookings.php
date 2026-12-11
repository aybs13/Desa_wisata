<?php

namespace App\Controllers;

use App\Libraries\Payments;
use App\Libraries\Quote;
use App\Models\BookingModel;
use App\Models\UnitModel;
use Config\Wisata;
use Midtrans\Snap;
use Midtrans\Transaction;
use Throwable;

class Bookings extends BaseController
{
    public function index()
    {
        return view('bookings/index', [
            'title'    => 'Pesanan saya',
            'bookings' => (new BookingModel())->withUnit()
                ->where('penyewaan.user_id', $this->userId())
                ->orderBy('penyewaan.id', 'DESC')
                ->findAll(),
        ]);
    }

    public function new()
    {
        return view('bookings/new', [
            'title'    => 'Pesan menginap',
            'units'    => (new UnitModel())->available(),
            'selected' => (int) $this->request->getGet('unit'),
            'config'   => config(Wisata::class),
        ]);
    }

    /** JSON price preview for the booking form. */
    public function quote()
    {
        $q = Quote::make(
            (int) $this->request->getGet('unit_id'),
            (string) $this->request->getGet('mulai'),
            (string) $this->request->getGet('selesai'),
            (string) $this->request->getGet('kupon'),
        );

        return $this->response->setJSON($q->toArray());
    }

    public function create()
    {
        $rules = [
            'unit_id'         => 'required|is_natural_no_zero',
            'nama_penyewa'    => 'required|min_length[3]|max_length[120]',
            'tanggal_mulai'   => 'required|valid_date[Y-m-d]',
            'tanggal_selesai' => 'required|valid_date[Y-m-d]',
            'kupon_kode'      => 'permit_empty|alpha_numeric|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $start = (string) $this->request->getPost('tanggal_mulai');
        $end   = (string) $this->request->getPost('tanggal_selesai');
        $q     = Quote::make((int) $this->request->getPost('unit_id'), $start, $end, (string) $this->request->getPost('kupon_kode'));

        if (! $q->ok()) {
            return redirect()->back()->withInput()->with('errors', $q->errors);
        }

        $config = config(Wisata::class);
        $model  = new BookingModel();
        $db     = db_connect();

        // Re-check availability inside a transaction right before saving.
        $db->transBegin();

        if ($model->overlaps((int) $q->unit['id'], $start, $end)) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', 'Unit baru saja dipesan orang lain untuk tanggal itu.');
        }

        $id = $model->insert([
            'user_id'         => $this->userId(),
            'unit_id'         => (int) $q->unit['id'],
            'nama_penyewa'    => trim((string) $this->request->getPost('nama_penyewa')),
            'tanggal_mulai'   => $start,
            'tanggal_selesai' => $end,
            'jam_mulai'       => $config->checkIn,
            'jam_selesai'     => $config->checkOut,
            'total_harga'     => $q->total,
            'kupon_kode'      => $q->coupon['kode'] ?? null,
            'diskon'          => $q->discount,
            'status'          => 'pending',
        ]);

        $db->transCommit();

        return redirect()->to('penyewaan/' . $id . '/bayar');
    }

    public function pay(int $id)
    {
        $booking = $this->own($id);

        if ($booking === null || $booking['status'] !== 'pending') {
            return redirect()->to('penyewaan')->with('error', 'Pesanan ini tidak bisa dibayar.');
        }

        $midtrans = Payments::configure();

        if ($midtrans->serverKey === '' || $midtrans->clientKey === '') {
            return redirect()->to('penyewaan')->with('error', 'Pembayaran belum aktif: kunci Midtrans belum diisi di .env.');
        }

        // A fresh order id each time, so an expired Snap token can be replaced.
        $orderId = 'NG-' . $booking['id'] . '-' . time();

        try {
            $snapToken = Snap::getSnapToken([
                'transaction_details' => ['order_id' => $orderId, 'gross_amount' => (int) $booking['total_harga']],
                'item_details'        => [[
                    'id' => 'UNIT-' . $booking['unit_id'], 'price' => (int) $booking['total_harga'], 'quantity' => 1,
                    'name' => mb_substr('Sewa ' . $booking['nama_unit'], 0, 50),
                ]],
                'customer_details' => ['first_name' => $booking['nama_penyewa'], 'email' => session()->get('email')],
            ]);
        } catch (Throwable $e) {
            log_message('error', 'Midtrans Snap error: ' . $e->getMessage());

            return redirect()->to('penyewaan')->with('error', 'Gagal menghubungi Midtrans. Coba lagi sebentar lagi.');
        }

        (new BookingModel())->update($id, ['order_id' => $orderId]);

        return view('bookings/pay', [
            'title'     => 'Bayar pesanan',
            'booking'   => $booking,
            'snapToken' => $snapToken,
            'snapJs'    => $midtrans->snapJsUrl(),
            'clientKey' => $midtrans->clientKey,
        ]);
    }

    /** After the Snap popup closes: asks Midtrans for the real status. */
    public function status(int $id)
    {
        $booking = $this->own($id);

        if ($booking === null || ! $booking['order_id']) {
            return redirect()->to('penyewaan');
        }

        if ($booking['status'] !== 'pending') {
            return redirect()->to('penyewaan');
        }

        Payments::configure();

        try {
            $result = Payments::apply($booking, (array) Transaction::status($booking['order_id']));
        } catch (Throwable $e) {
            return redirect()->to('penyewaan')->with('message', 'Pembayaran belum tercatat. Status akan diperbarui otomatis.');
        }

        return redirect()->to('penyewaan')->with(...match ($result) {
            'paid'     => ['message', 'Pembayaran diterima. Sampai jumpa di Ne\' Gandeng!'],
            'failed'   => ['error', 'Pembayaran gagal atau kedaluwarsa. Pesanan dibatalkan.'],
            'mismatch' => ['error', 'Nominal pembayaran tidak sesuai. Hubungi admin.'],
            default    => ['message', 'Pembayaran masih menunggu. Selesaikan sesuai instruksi Midtrans.'],
        });
    }

    public function cancel(int $id)
    {
        $booking = $this->own($id);

        if ($booking === null || $booking['status'] !== 'pending') {
            return redirect()->to('penyewaan')->with('error', 'Hanya pesanan yang belum dibayar yang bisa dibatalkan.');
        }

        (new BookingModel())->update($id, ['status' => 'dibatalkan']);

        return redirect()->to('penyewaan')->with('message', 'Pesanan dibatalkan.');
    }

    public function refund(int $id)
    {
        $booking = $this->own($id);

        if ($booking === null || $booking['status'] !== 'disetujui') {
            return redirect()->to('penyewaan')->with('error', 'Refund hanya untuk pesanan yang sudah dibayar.');
        }

        return view('bookings/refund', [
            'title'    => 'Ajukan refund',
            'booking'  => $booking,
            'whatsapp' => config(Wisata::class)->whatsapp,
        ]);
    }

    public function requestRefund(int $id)
    {
        $booking = $this->own($id);

        if ($booking === null || $booking['status'] !== 'disetujui') {
            return redirect()->to('penyewaan')->with('error', 'Refund hanya untuk pesanan yang sudah dibayar.');
        }

        if (! $this->validate(['alasan_refund' => 'required|min_length[10]|max_length[1000]'])) {
            return redirect()->back()->withInput()->with('error', 'Tuliskan alasan refund minimal 10 karakter.');
        }

        (new BookingModel())->update($id, [
            'alasan_refund' => trim((string) $this->request->getPost('alasan_refund')),
            'status_refund' => 'diproses',
        ]);

        return redirect()->to('penyewaan/' . $id . '/refund')->with('message', 'Permintaan refund terkirim. Admin akan menghubungi Anda.');
    }

    private function own(int $id): ?array
    {
        return (new BookingModel())->withUnit()
            ->where('penyewaan.id', $id)
            ->where('penyewaan.user_id', $this->userId())
            ->first();
    }

    private function userId(): int
    {
        return (int) session()->get('user_id');
    }
}
