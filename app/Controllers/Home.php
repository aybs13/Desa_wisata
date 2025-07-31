<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('layouts/landing', [
            'title' => 'Selamat Datang di Ne\' Gandeng'
        ]);
    }

}
