<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\KuponDiskonModel;

class KuponController extends BaseController
{
    public function cek($kode)
    {
        $kuponModel = new KuponDiskonModel();
        $kupon = $kuponModel
            ->where('kode', $kode)
            ->where('status', 'aktif')
            ->where('tanggal_mulai <=', date('Y-m-d'))
            ->where('tanggal_selesai >=', date('Y-m-d'))
            ->first();

        if (!$kupon) {
            return $this->response->setJSON(['valid' => false, 'message' => 'Kupon tidak valid']);
        }

        return $this->response->setJSON([
            'valid' => true,
            'tipe' => $kupon['tipe'],
            'nilai' => $kupon['nilai'],
            'message' => 'Kupon berlaku'
        ]);
    }
}
