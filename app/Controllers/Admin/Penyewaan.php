<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PenyewaanModel;

class Penyewaan extends BaseController
{
    protected $penyewaanModel;

    public function __construct()
    {
        $this->penyewaanModel = new PenyewaanModel();
    }

    public function index()
    {
        $data['penyewaan'] = $this->penyewaanModel
            ->join('unit', 'unit.id = penyewaan.unit_id')
            ->select('penyewaan.*, unit.nama_unit, unit.jenis')
            ->orderBy('penyewaan.created_at', 'DESC')
            ->findAll();

        return view('admin/penyewaan/index', $data);
    }

    public function editRefund($id)
    {
        $penyewaan = $this->penyewaanModel->find($id);
        if (!$penyewaan) {
            return redirect()->to('/admin/penyewaan')->with('error', 'Data penyewaan tidak ditemukan');
        }

        $data['penyewaan'] = $penyewaan;
        return view('admin/penyewaan/edit_refund', $data);
    }

    public function updateRefund($id)
    {
        $rules = [
            'status_refund' => 'required|in_list[belum,diproses,selesai]',
            'alasan_refund' => 'permit_empty|string',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Pastikan status refund dipilih.');
        }

        $this->penyewaanModel->update($id, [
            'status_refund' => $this->request->getPost('status_refund'),
            'alasan_refund' => $this->request->getPost('alasan_refund'),
        ]);

        return redirect()->to('/admin/penyewaan')->with('success', 'Status refund berhasil diperbarui');
    }
}
