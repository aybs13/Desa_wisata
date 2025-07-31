<?php

namespace App\Controllers;

use App\Models\PenyewaanModel;
use App\Models\UserModel;
use App\Models\UnitModel;
use CodeIgniter\Controller;

class Dashboard extends BaseController
{
    public function index()
    {
        $penyewaanModel = new PenyewaanModel();
        $userModel = new UserModel();
        $unitModel = new UnitModel();

        // Data statistik
        $totalPenyewaan = $penyewaanModel->countAllResults();
        $totalUser = $userModel->where('role', 'user')->countAllResults();
        $pendingPenyewaan = $penyewaanModel->where('status', 'pending')->countAllResults();
        $totalUnit = $unitModel->countAllResults();

        // Data grafik per bulan (12 bulan terakhir)
        $db = \Config\Database::connect();
        $query = $db->query("SELECT MONTH(tanggal_mulai) AS bulan, COUNT(*) AS total 
                                FROM penyewaan 
                                WHERE YEAR(tanggal_mulai) = YEAR(CURDATE()) 
                                GROUP BY MONTH(tanggal_mulai)");
        $grafik = array_fill(1, 12, 0);
        foreach ($query->getResult() as $row) {
            $grafik[(int)$row->bulan] = (int)$row->total;
        }

        $data = [
            'title' => 'Dashboard Admin',
            'total_penyewaan' => $totalPenyewaan,
            'total_user' => $totalUser,
            'pending_penyewaan' => $pendingPenyewaan,
            'total_unit' => $totalUnit,
            'grafik_data' => json_encode(array_values($grafik))
        ];

        return view('dashboard/index', $data);
    }
}
