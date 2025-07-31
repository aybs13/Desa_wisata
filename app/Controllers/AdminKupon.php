<?php

namespace App\Controllers;

use App\Models\KuponModel;

class AdminKupon extends BaseController
{
    protected $kuponModel;

    public function __construct()
    {
        $this->kuponModel = new KuponModel();
    }

    public function index()
    {
        try {
            $data = [
                'title' => 'Manajemen Kupon',
                'kupon' => $this->kuponModel->findAll()
            ];

            return view('admin/kupon/index', $data);
        } catch (\Exception $e) {
            return view('errors/custom_error', ['message' => $e->getMessage()]);
        }
    }

    public function create()
    {
        return view('admin/kupon/create', [
            'title' => 'Tambah Kupon'
        ]);
    }

    public function store()
    {
        if (!$this->validate([
            'kode' => 'required|alpha_numeric|is_unique[kupon.kode]',
            'nilai' => 'required|numeric',
            'tanggal_mulai' => 'required|valid_date',
            'tanggal_selesai' => 'required|valid_date',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Input tidak valid.');
        }

        try {
            $this->kuponModel->save([
                'kode' => $this->request->getPost('kode'),
                'nilai' => $this->request->getPost('nilai'),
                'tanggal_mulai' => $this->request->getPost('tanggal_mulai'),
                'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
                'status' => 'aktif',
            ]);

            return redirect()->to('/admin/kupon')->with('success', 'Kupon berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan kupon.');
        }
    }


    public function edit($id)
    {
        $kupon = $this->kuponModel->find($id);

        if (!$kupon) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kupon tidak ditemukan');
        }

        return view('admin/kupon/edit', [
            'title' => 'Edit Kupon',
            'kupon' => $kupon
        ]);
    }

    public function update($id)
    {
        if (!$this->validate([
            'kode' => "required|alpha_numeric|is_unique[kupon.kode,id,{$id}]",
            'nilai' => 'required|numeric',
            'tanggal_mulai' => 'required|valid_date',
            'tanggal_selesai' => 'required|valid_date',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Input tidak valid.');
        }

    }

    public function delete($id)
    {
        try {
            $this->kuponModel->delete($id);
            session()->setFlashdata('success', 'Kupon berhasil dihapus.');
            return redirect()->to('/admin/kupon');
        } catch (\Exception $e) {
            return view('errors/custom_error', ['message' => $e->getMessage()]);
        }
    }
}
