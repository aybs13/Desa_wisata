<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\UnitModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $year = (int) date('Y');

        // Revenue per month from paid bookings, grouped in PHP so it works on any database.
        $paid = (new BookingModel())
            ->select('tanggal_mulai, total_harga')
            ->where('status', 'disetujui')
            ->where('tanggal_mulai >=', $year . '-01-01')
            ->where('tanggal_mulai <=', $year . '-12-31')
            ->findAll();

        $monthly = array_fill(1, 12, 0);
        foreach ($paid as $row) {
            $monthly[(int) date('n', strtotime($row['tanggal_mulai']))] += (int) $row['total_harga'];
        }

        $bookings = new BookingModel();

        return view('admin/dashboard', [
            'title'   => 'Dashboard',
            'year'    => $year,
            'monthly' => $monthly,
            'stats'   => [
                'revenue'  => array_sum($monthly),
                'paid'     => count($paid),
                'pending'  => $bookings->where('status', 'pending')->countAllResults(),
                'refunds'  => (new BookingModel())->where('status_refund', 'diproses')->countAllResults(),
                'units'    => (new UnitModel())->countAllResults(),
                'guests'   => (new UserModel())->where('role', 'user')->countAllResults(),
            ],
            'upcoming' => (new BookingModel())->withUnit()
                ->where('penyewaan.status', 'disetujui')
                ->where('penyewaan.tanggal_selesai >=', date('Y-m-d'))
                ->orderBy('penyewaan.tanggal_mulai')
                ->findAll(6),
        ]);
    }
}
