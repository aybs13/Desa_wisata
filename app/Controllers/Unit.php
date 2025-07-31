<?php
namespace App\Controllers;
use App\Models\UnitModel;

class Unit extends BaseController
{
    protected $unitModel;

    public function __construct()
    {
        $this->unitModel = new UnitModel();
    }

    public function index()
    {
        $data['units'] = $this->unitModel->findAll();
        return view('unit/index', $data);
    }

    public function galeri()
    {
        $data['units'] = $this->unitModel->findAll();
        return view('unit/galeri', $data);
    }

    public function detail($id)
    {
        $unit = $this->unitModel->find($id);
        if (!$unit) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Unit tidak ditemukan');
        }

        return view('unit/detail', ['unit' => $unit]);
    }

    public function create()
    {
        return view('unit/create');
    }

    public function store()
    {
        $gambar = $this->request->getFile('gambar');
        $gambarName = null;

        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            $gambarName = $gambar->getRandomName();
            $gambar->move('uploads/unit', $gambarName);
        }

        $this->unitModel->insert([
            'nama_unit' => $this->request->getPost('nama_unit'),
            'jenis' => $this->request->getPost('jenis'),
            'harga' => $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'gambar' => $gambarName,
            'status' => 'tersedia',
        ]);

        return redirect()->to('/galeri-unit')->with('success', 'Unit berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $unit = $this->unitModel->find($id);
        if (!$unit) {
            return redirect()->to('/galeri-unit')->with('error', 'Unit tidak ditemukan.');
        }

        return view('unit/edit', ['unit' => $unit]);
    }

    public function update($id)
    {
        $unit = $this->unitModel->find($id);
        if (!$unit) {
            return redirect()->to('/galeri-unit')->with('error', 'Unit tidak ditemukan.');
        }

        $gambar = $this->request->getFile('gambar');
        $gambarName = $unit['gambar'];

        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            $gambarName = $gambar->getRandomName();
            $gambar->move('uploads/unit', $gambarName);

            // Hapus gambar lama
            if ($unit['gambar'] && file_exists('uploads/unit/' . $unit['gambar'])) {
                unlink('uploads/unit/' . $unit['gambar']);
            }
        }

        $this->unitModel->update($id, [
            'nama_unit' => $this->request->getPost('nama_unit'),
            'jenis' => $this->request->getPost('jenis'),
            'harga' => $this->request->getPost('harga'),

            'deskripsi' => $this->request->getPost('deskripsi'),
            'gambar' => $gambarName,
        ]);

        return redirect()->to('/galeri-unit')->with('success', 'Unit berhasil diperbarui.');
    }

    public function delete($id)
    {
        $unit = $this->unitModel->find($id);
        if (!$unit) {
            return redirect()->to('/galeri-unit')->with('error', 'Unit tidak ditemukan.');
        }

        if ($unit['gambar'] && file_exists('uploads/unit/' . $unit['gambar'])) {
            unlink('uploads/unit/' . $unit['gambar']);
        }

        $this->unitModel->delete($id);
        return redirect()->to('/galeri-unit')->with('success', 'Unit berhasil dihapus.');
    }
}
