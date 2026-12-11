<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CouponModel;

class Coupons extends BaseController
{
    public function index()
    {
        return view('admin/coupons', ['title' => 'Kupon', 'coupons' => (new CouponModel())->orderBy('tanggal_selesai', 'DESC')->findAll()]);
    }

    public function new()
    {
        return view('admin/coupon_form', ['title' => 'Tambah kupon', 'coupon' => null]);
    }

    public function create()
    {
        if (! $this->validate($this->rules(null))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new CouponModel())->insert($this->collect());

        return redirect()->to('admin/kupon')->with('message', 'Kupon ditambahkan.');
    }

    public function edit(int $id)
    {
        $coupon = (new CouponModel())->find($id);

        return $coupon === null
            ? redirect()->to('admin/kupon')->with('error', 'Kupon tidak ditemukan.')
            : view('admin/coupon_form', ['title' => 'Ubah kupon', 'coupon' => $coupon]);
    }

    public function update(int $id)
    {
        if ((new CouponModel())->find($id) === null) {
            return redirect()->to('admin/kupon')->with('error', 'Kupon tidak ditemukan.');
        }

        if (! $this->validate($this->rules($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new CouponModel())->update($id, $this->collect());

        return redirect()->to('admin/kupon')->with('message', 'Kupon diperbarui.');
    }

    public function delete(int $id)
    {
        (new CouponModel())->delete($id);

        return redirect()->to('admin/kupon')->with('message', 'Kupon dihapus.');
    }

    private function rules(?int $id): array
    {
        $max = $this->request->getPost('tipe') === 'persen' ? 'less_than_equal_to[100]' : 'less_than_equal_to[100000000]';

        return [
            'kode'            => 'required|alpha_numeric|min_length[3]|max_length[50]|is_unique[kupon.kode,id,' . ($id ?? 0) . ']',
            'tipe'            => 'required|in_list[persen,rupiah]',
            'nilai'           => 'required|is_natural_no_zero|' . $max,
            'status'          => 'required|in_list[aktif,nonaktif]',
            'tanggal_mulai'   => 'required|valid_date[Y-m-d]',
            'tanggal_selesai' => 'required|valid_date[Y-m-d]',
        ];
    }

    private function collect(): array
    {
        $start = (string) $this->request->getPost('tanggal_mulai');
        $end   = (string) $this->request->getPost('tanggal_selesai');

        return [
            'kode'            => strtoupper(trim((string) $this->request->getPost('kode'))),
            'tipe'            => (string) $this->request->getPost('tipe'),
            'nilai'           => (int) $this->request->getPost('nilai'),
            'status'          => (string) $this->request->getPost('status'),
            'tanggal_mulai'   => min($start, $end),
            'tanggal_selesai' => max($start, $end),
        ];
    }
}
