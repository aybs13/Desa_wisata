<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PenyewaanModel;
use App\Libraries\Midtrans as MidtransLib;
use App\Models\UnitModel;
use App\Models\KuponModel;

class Penyewaan extends BaseController
{
    protected $penyewaanModel;
    protected $unitModel;
    protected $kuponModel;

    public function __construct()
    {
        $this->penyewaanModel = new PenyewaanModel();
        $this->unitModel = new UnitModel();
        $this->kuponModel = new KuponModel();
    }


    public function index()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('penyewaan');
        $builder->select('penyewaan.*, unit.nama_unit, unit.jenis');
        $builder->join('unit', 'unit.id = penyewaan.unit_id', 'left');

        if (session()->get('role') !== 'admin') {
            $builder->where('penyewaan.user_id', session()->get('user_id'));
        }

        $penyewaan = $builder->get()->getResultArray();

        return view('penyewaan/index', [
            'title' => 'Data Penyewaan',
            'penyewaan' => $penyewaan,
            'search' => $this->request->getGet('search')
        ]);
    }

    public function create()
    {
        $unitModel = new \App\Models\UnitModel();
        $units = $unitModel->where('status', 'tersedia')->findAll();

        return view('penyewaan/create', [
            'units' => $units
        ]);
    }


    public function store()
    {
        helper(['form']);
        $validation = \Config\Services::validation();

        $rules = [
            'unit_id'         => 'required|integer',
            'nama_penyewa'    => 'required|string',
            'tanggal_mulai'   => 'required|valid_date',
            'tanggal_selesai' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $validation->listErrors());
        }

        // Ambil user dari session
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('/login')->with('error', 'Anda harus login terlebih dahulu.');
        }

        // Ambil data input
        $namaPenyewa    = $this->request->getPost('nama_penyewa');
        $unitId         = $this->request->getPost('unit_id');
        $tanggalMulai   = $this->request->getPost('tanggal_mulai');
        $tanggalSelesai = $this->request->getPost('tanggal_selesai');
        $kuponKode      = $this->request->getPost('kupon_kode');

        // Set jam mulai dan selesai default
        $jamMulai       = '18:00';
        $jamSelesai     = '08:00';

        // Ambil data unit
        $unitModel = new \App\Models\UnitModel();
        $unit = $unitModel->find($unitId);

        if (!$unit) {
            return redirect()->back()->withInput()->with('error', 'Unit tidak ditemukan.');
        }

        // Hitung durasi malam
        $mulai = new \DateTime($tanggalMulai);
        $selesai = new \DateTime($tanggalSelesai);
        $interval = $mulai->diff($selesai);
        $malam = (int) $interval->days;

        if ($malam <= 0) {
            return redirect()->back()->withInput()->with('error', 'Tanggal penyewaan minimal 1 malam.');
        }

        // Hitung total harga
        $hargaPerMalam = $unit['jenis'] == 'tongkonan' ? 650000 : 250000;
        $totalHarga = $malam * $hargaPerMalam;

        // Cek kupon
        $diskon = 0;
        if ($kuponKode) {
            $kuponModel = new \App\Models\KuponModel();
            $kupon = $kuponModel
                ->where('kode', $kuponKode)
                ->where('status', 'aktif')
                ->where('tanggal_mulai <=', date('Y-m-d'))
                ->where('tanggal_selesai >=', date('Y-m-d'))
                ->first();

            if ($kupon) {
                if ($kupon['tipe'] == 'persen') {
                    $diskon = ($kupon['nilai'] / 100) * $totalHarga;
                } else {
                    $diskon = $kupon['nilai'];
                }
                $diskon = min($diskon, $totalHarga);
            }
        }

        // Validasi bentrok jadwal
        $penyewaanModel = new \App\Models\PenyewaanModel();
        $bentrok = $penyewaanModel->where('unit_id', $unitId)
            ->where('status !=', 'ditolak')
            ->groupStart()
                ->where("tanggal_mulai <=", $tanggalSelesai)
                ->where("tanggal_selesai >=", $tanggalMulai)
            ->groupEnd()
            ->first();

        if ($bentrok) {
            return redirect()->back()->withInput()->with('error', 'Unit sudah disewa pada rentang tanggal tersebut.');
        }

        // Simpan data penyewaan
        $penyewaanModel->save([
            'user_id'         => $userId,
            'unit_id'         => $unitId,
            'nama_penyewa'    => $namaPenyewa,
            'tanggal_mulai'   => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'jam_mulai'       => $jamMulai,
            'jam_selesai'     => $jamSelesai,
            'status'          => 'pending',
            'total_harga'     => $totalHarga - $diskon,
            'kupon_kode'      => $kuponKode,
            'diskon'          => $diskon
        ]);

        return redirect()->to('/penyewaan')->with('success', 'Penyewaan berhasil ditambahkan.');
    }


    private function getHargaPerJam($unit_id)
    {
        $unitModel = new UnitModel();
        $unit = $unitModel->find($unit_id);
        return $unit['jenis'] === 'tongkonan' ? 650 : 250;
    }

    public function getUnitTersedia()
    {
        $jenis = $this->request->getGet('jenis');
        if (!$jenis) {
            return $this->response->setJSON([]);
        }

        $unitModel = new \App\Models\UnitModel();

        $units = $unitModel->where('jenis', $jenis)->where('status', 'tersedia')->findAll();

        // Perbaiki key 'nama' agar cocok dengan JS
        $formattedUnits = array_map(function ($unit) {
            return [
                'id' => $unit['id'],
                'nama' => $unit['nama_unit'], // JavaScript expects this as 'nama'
            ];
        }, $units);

        return $this->response->setJSON($formattedUnits);
    }


    public function getUnitTerpakai()
    {
        $request = $this->request->getJSON(true); // Terima data JSON dari fetch

        $jenis = $request['jenis'];
        $tanggalMulai = $request['tanggal_mulai'];
        $tanggalSelesai = $request['tanggal_selesai'];
        $jamMulai = $request['jam_mulai'];
        $jamSelesai = $request['jam_selesai'];

        // Waktu mulai & selesai dalam satu format waktu lengkap
        $startDateTime = $tanggalMulai . ' ' . $jamMulai . ':00';
        $endDateTime = $tanggalSelesai . ' ' . $jamSelesai . ':00';

        $penyewaanModel = new PenyewaanModel();
        $unitModel = new UnitModel();

        // Ambil semua unit sesuai jenis
        $unitSemua = $unitModel->where('jenis', $jenis)->findAll();
        $unitTerpakaiId = [];

        // Ambil semua penyewaan aktif dengan jenis yang sama dan waktu saling bertumpuk
        $penyewaanBentrok = $penyewaanModel
            ->where('jenis', $jenis)
            ->where('status !=', 'dibatalkan') // jika ada status dibatalkan
            ->groupStart()
                ->where("CONCAT(tanggal_mulai, ' ', jam_mulai) <", $endDateTime)
                ->where("CONCAT(tanggal_selesai, ' ', jam_selesai) >", $startDateTime)
            ->groupEnd()
            ->findAll();

        foreach ($penyewaanBentrok as $row) {
            $unitTerpakaiId[] = $row['unit_id'];
        }

        // Filter unit yang tidak sedang digunakan
        $unitTersedia = array_filter($unitSemua, function($unit) use ($unitTerpakaiId) {
            return !in_array($unit['id'], $unitTerpakaiId);
        });

        // Hanya kirim data yang diperlukan ke frontend
        $result = array_map(function($unit) {
            return [
                'id' => $unit['id'],
                'nama_unit' => $unit['nama_unit'],
                'jenis' => $unit['jenis']
            ];
        }, $unitTersedia);

        return $this->response->setJSON($result);
    }


    public function delete($id)
    {
        $this->penyewaanModel->delete($id);
        return redirect()->to('/penyewaan')->with('success', 'Data penyewaan berhasil dihapus.');
    }

    public function bayar($id)
    {
        $penyewaan = $this->penyewaanModel->find($id);

        if (!$penyewaan) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Penyewaan tidak ditemukan');
        }

        $midtrans = new MidtransLib();

        // ✅ Ambil total harga dari penyewaan yang tersimpan
        $total_harga = $penyewaan['total_harga'];

        $params = [
            'transaction_details' => [
                'order_id' => 'ORDER-' . time(),
                'gross_amount' => $total_harga,
            ],
            'customer_details' => [
                'first_name' => $penyewaan['nama_penyewa'],
                'email' => 'dummy@example.com',
            ]
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        return view('penyewaan/bayar', [
            'title' => 'Bayar Penyewaan',
            'snapToken' => $snapToken,
            'penyewaan' => $penyewaan
        ]);
    }


    public function updateStatus($id)
    {
        $penyewaan = $this->penyewaanModel->find($id);

        if (!$penyewaan) {
            return $this->response->setStatusCode(404)->setJSON(['message' => 'Penyewaan tidak ditemukan']);
        }

        // Update status jadi "disetujui"
        $this->penyewaanModel->update($id, [
            'status' => 'disetujui'
        ]);

        return $this->response->setJSON(['message' => 'Status updated successfully']);
    }

    public function cekJadwal()
    {
        $unit_id = $this->request->getPost('unit_id');
        $tanggal_mulai = $this->request->getPost('tanggal_mulai');
        $tanggal_selesai = $this->request->getPost('tanggal_selesai');

        $model = new \App\Models\PenyewaanModel();

        $bentrok = $model->where('unit_id', $unit_id)
            ->where('status !=', 'dibatalkan')
            ->groupStart()
                ->where('tanggal_mulai <=', $tanggal_selesai)
                ->where('tanggal_selesai >=', $tanggal_mulai)
            ->groupEnd()
            ->countAllResults();

        return $this->response->setJSON(['bentrok' => $bentrok > 0]);
    }


    public function cekKupon()
    {
        $kode = $this->request->getGet('kode');
        $kuponModel = new KuponModel();
        $kupon = $kuponModel
            ->where('kode', $kode)
            ->where('status', 'aktif')
            ->where('tanggal_mulai <=', date('Y-m-d'))
            ->where('tanggal_selesai >=', date('Y-m-d'))
            ->first();

        if ($kupon) {
            $diskon = ($kupon['tipe'] === 'persen') ? "{$kupon['nilai']}%" : "Rp" . number_format($kupon['nilai'], 0, ',', '.');
            return $this->response->setJSON(['valid' => true, 'diskon' => $diskon]);
        }

        return $this->response->setJSON(['valid' => false]);
    }


    public function cekBentrok()
    {
        $unitId = $this->request->getGet('unit_id');
        $mulai = $this->request->getGet('mulai');
        $selesai = $this->request->getGet('selesai');

        $penyewaanModel = new \App\Models\PenyewaanModel();

        $bentrok = $penyewaanModel->where('unit_id', $unitId)
            ->where('status !=', 'dibatalkan')
            ->groupStart()
                ->where("tanggal_mulai <=", $selesai)
                ->where("tanggal_selesai >=", $mulai)
            ->groupEnd()
            ->countAllResults();

        return $this->response->setJSON([
            'bentrok' => $bentrok > 0
        ]);
    }

    public function getUnitDetail($id)
    {
        $unitModel = new \App\Models\UnitModel();
        $unit = $unitModel->find($id);

        if (!$unit) {
            return $this->response->setJSON(['error' => 'Unit tidak ditemukan'])->setStatusCode(404);
        }

        return $this->response->setJSON([
            'harga'     => $unit['harga']
        ]);
    }

    public function refund($id)
    {
        $penyewaan = $this->penyewaanModel->find($id);

        // Validasi: data harus ada dan milik user yang login
        if (!$penyewaan || $penyewaan['user_id'] != session()->get('user_id')) {
            return redirect()->to('/penyewaan')->with('error', 'Penyewaan tidak ditemukan.');
        }

        // Tampilkan view form refund dengan data penyewaan
        return view('penyewaan/refund', ['penyewaan' => $penyewaan]);
    }

    public function submitRefund($id)
    {
        $penyewaan = $this->penyewaanModel->find($id);

        // Validasi: data harus ada dan milik user yang login
        if (!$penyewaan || $penyewaan['user_id'] != session()->get('user_id')) {
            return redirect()->to('/penyewaan')->with('error', 'Penyewaan tidak valid.');
        }

        $alasan = $this->request->getPost('alasan_refund');

        // Update database: simpan alasan refund dan status 'diproses'
        $this->penyewaanModel->update($id, [
            'alasan_refund' => $alasan,
            'status_refund' => 'diproses'
        ]);

        // Redirect ke WhatsApp admin dengan pesan otomatis
        $adminPhone = '6281234567890'; // Ganti dengan nomor admin yang valid
        $pesan = rawurlencode("Halo Admin, saya ingin refund untuk penyewaan dengan ID: $id. Alasan: $alasan");
        $waLink = "https://wa.me/$adminPhone?text=$pesan";

        return redirect()->to($waLink);
    }

}
