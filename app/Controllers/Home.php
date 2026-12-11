<?php

namespace App\Controllers;

use App\Models\UnitModel;

class Home extends BaseController
{
    public function index()
    {
        $units = new UnitModel();

        return view('home', [
            'title'  => "Ne' Gandeng — Menginap di Tongkonan, Toraja",
            'units'  => $units->available(),
            'prices' => $units->startingPrices(),
            'fullWidth' => true,
        ]);
    }
}
