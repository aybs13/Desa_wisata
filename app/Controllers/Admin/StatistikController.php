<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PenyewaanModel;
use App\Models\UnitModel;
use App\Models\KuponModel;
use CodeIgniter\I18n\Time;

class StatistikController extends BaseController
{
    public function index()
    {
        $penyewaanModel = new PenyewaanModel();
        $unitModel = new UnitModel();
        $kuponModel = new KuponModel();

        // Statistik total
        $totalPenyewaan = $penyewaanModel->countAll();
        $totalPendapatan = $penyewaanModel->selectSum('total_harga')->where('status', 'disetujui')->first()['total_harga'];
        $unitFavorit = $penyewaanModel
            ->select('unit.nama_unit, COUNT(*) as jumlah')
            ->join('unit', 'unit.id = penyewaan.unit_id')
            ->groupBy('unit_id')
            ->orderBy('jumlah', 'DESC')
            ->limit(1)
            ->first();
        $kuponTerpakai = $penyewaanModel->where("kupon_kode IS NOT NULL")->where("kupon_kode !=", "")->countAllResults();

        // Pendapatan bulanan tahun ini
        $pendapatanBulanan = $penyewaanModel
            ->select("MONTH(tanggal_mulai) as bulan, SUM(total_harga) as total")
            ->where('YEAR(tanggal_mulai)', date('Y'))
            ->where('status', 'disetujui')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->findAll();

        return view('admin/statistik/index', [
            'totalPenyewaan' => $totalPenyewaan,
            'totalPendapatan' => $totalPendapatan,
            'unitFavorit' => $unitFavorit,
            'kuponTerpakai' => $kuponTerpakai,
            'pendapatanBulanan' => $pendapatanBulanan,
        ]);
    }
}
