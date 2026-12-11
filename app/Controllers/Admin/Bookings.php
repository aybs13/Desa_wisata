<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;

class Bookings extends BaseController
{
    private const STATUSES = ['pending', 'disetujui', 'ditolak', 'dibatalkan'];
    private const REFUNDS  = ['diproses', 'selesai', 'ditolak'];

    public function index()
    {
        $status = (string) $this->request->getGet('status');
        $q      = trim((string) $this->request->getGet('q'));
        $model  = (new BookingModel())->withUnit();

        if (in_array($status, self::STATUSES, true)) {
            $model->where('penyewaan.status', $status);
        } elseif ($status === 'refund') {
            $model->where('penyewaan.status_refund IS NOT NULL');
        }

        if ($q !== '') {
            $model->groupStart()->like('penyewaan.nama_penyewa', $q)->orLike('unit.nama_unit', $q)->orLike('penyewaan.kupon_kode', $q)->groupEnd();
        }

        return view('admin/bookings', [
            'title'    => 'Penyewaan',
            'bookings' => $model->orderBy('penyewaan.id', 'DESC')->findAll(200),
            'status'   => $status,
            'q'        => $q,
        ]);
    }

    public function setStatus(int $id)
    {
        $status = (string) $this->request->getPost('status');

        if (! in_array($status, self::STATUSES, true) || (new BookingModel())->find($id) === null) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $data = ['status' => $status];
        if ($status === 'disetujui') {
            $data['dibayar_pada'] = date('Y-m-d H:i:s');
        }

        (new BookingModel())->update($id, $data);

        return redirect()->back()->with('message', 'Status pesanan #' . $id . ' diubah.');
    }

    public function setRefund(int $id)
    {
        $refund = (string) $this->request->getPost('status_refund');

        if (! in_array($refund, self::REFUNDS, true) || (new BookingModel())->find($id) === null) {
            return redirect()->back()->with('error', 'Status refund tidak valid.');
        }

        $data = ['status_refund' => $refund];
        if ($refund === 'selesai') {
            $data['status'] = 'dibatalkan'; // refunded stays are released
        }

        (new BookingModel())->update($id, $data);

        return redirect()->back()->with('message', 'Refund pesanan #' . $id . ' diperbarui.');
    }
}
