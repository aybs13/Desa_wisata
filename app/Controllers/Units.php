<?php

namespace App\Controllers;

use App\Models\UnitModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Units extends BaseController
{
    public function index()
    {
        $jenis = $this->request->getGet('jenis');
        $model = new UnitModel();

        if (in_array($jenis, ['tongkonan', 'lumbung'], true)) {
            $model->where('jenis', $jenis);
        }

        return view('units/index', [
            'title' => 'Pilih unit',
            'units' => $model->where('status', 'tersedia')->orderBy('harga', 'DESC')->findAll(),
            'jenis' => $jenis,
        ]);
    }

    public function show(int $id)
    {
        $unit = (new UnitModel())->find($id);

        if ($unit === null || $unit['status'] !== 'tersedia') {
            throw PageNotFoundException::forPageNotFound('Unit tidak ditemukan.');
        }

        return view('units/show', ['title' => $unit['nama_unit'], 'unit' => $unit]);
    }
}
