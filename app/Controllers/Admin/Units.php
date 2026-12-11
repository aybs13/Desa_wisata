<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\UnitModel;

class Units extends BaseController
{
    private const UPLOADS = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'unit';

    public function index()
    {
        return view('admin/units', ['title' => 'Unit', 'units' => (new UnitModel())->orderBy('jenis', 'DESC')->orderBy('nama_unit')->findAll()]);
    }

    public function new()
    {
        return view('admin/unit_form', ['title' => 'Tambah unit', 'unit' => null]);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data           = $this->collect();
        $data['gambar'] = $this->storeImage();
        (new UnitModel())->insert($data);

        return redirect()->to('admin/unit')->with('message', 'Unit ditambahkan.');
    }

    public function edit(int $id)
    {
        $unit = (new UnitModel())->find($id);

        return $unit === null
            ? redirect()->to('admin/unit')->with('error', 'Unit tidak ditemukan.')
            : view('admin/unit_form', ['title' => 'Ubah unit', 'unit' => $unit]);
    }

    public function update(int $id)
    {
        $model = new UnitModel();
        $unit  = $model->find($id);

        if ($unit === null) {
            return redirect()->to('admin/unit')->with('error', 'Unit tidak ditemukan.');
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data  = $this->collect();
        $image = $this->storeImage();

        if ($image !== null) {
            $this->deleteImage($unit['gambar']);
            $data['gambar'] = $image;
        }

        $model->update($id, $data);

        return redirect()->to('admin/unit')->with('message', 'Unit diperbarui.');
    }

    public function delete(int $id)
    {
        $model = new UnitModel();
        $unit  = $model->find($id);

        if ($unit === null) {
            return redirect()->to('admin/unit');
        }

        if ((new BookingModel())->where('unit_id', $id)->countAllResults() > 0) {
            $model->update($id, ['status' => 'nonaktif']);

            return redirect()->to('admin/unit')->with('message', 'Unit punya riwayat pesanan, jadi dinonaktifkan (tidak dihapus).');
        }

        $model->delete($id);
        $this->deleteImage($unit['gambar']);

        return redirect()->to('admin/unit')->with('message', 'Unit dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama_unit' => 'required|max_length[120]',
            'jenis'     => 'required|in_list[tongkonan,lumbung]',
            'harga'     => 'required|is_natural_no_zero|less_than_equal_to[100000000]',
            'status'    => 'required|in_list[tersedia,nonaktif]',
            'deskripsi' => 'permit_empty|max_length[2000]',
            'gambar'    => 'permit_empty|is_image[gambar]|mime_in[gambar,image/jpeg,image/png,image/webp]|max_size[gambar,4096]',
        ];
    }

    private function collect(): array
    {
        return [
            'nama_unit' => trim((string) $this->request->getPost('nama_unit')),
            'jenis'     => (string) $this->request->getPost('jenis'),
            'harga'     => (int) $this->request->getPost('harga'),
            'status'    => (string) $this->request->getPost('status'),
            'deskripsi' => trim((string) $this->request->getPost('deskripsi')) ?: null,
        ];
    }

    private function storeImage(): ?string
    {
        $file = $this->request->getFile('gambar');

        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $name = $file->getRandomName();
        $file->move(self::UPLOADS, $name);

        return $name;
    }

    private function deleteImage(?string $name): void
    {
        $path = self::UPLOADS . DIRECTORY_SEPARATOR . basename((string) $name);

        if ($name && is_file($path)) {
            unlink($path);
        }
    }
}
