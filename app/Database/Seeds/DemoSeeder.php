<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Demo data: php spark db:seed DemoSeeder
 *
 *   admin@negandeng.test / admin123
 *   tamu@negandeng.test  / tamu12345
 */
class DemoSeeder extends Seeder
{
    public function run()
    {
        $users = $this->db->table('users');

        foreach ([
            ['username' => 'Admin Ne\' Gandeng', 'email' => 'admin@negandeng.test', 'password' => 'admin123', 'role' => 'admin'],
            ['username' => 'Tamu Demo', 'email' => 'tamu@negandeng.test', 'password' => 'tamu12345', 'role' => 'user'],
        ] as $u) {
            if ($users->where('email', $u['email'])->countAllResults() === 0) {
                $u['password'] = password_hash($u['password'], PASSWORD_DEFAULT);
                $users->insert($u);
            }
        }

        $units = $this->db->table('unit');

        if ($units->countAllResults() === 0) {
            $now = date('Y-m-d H:i:s');
            $units->insertBatch([
                ['nama_unit' => 'Tongkonan Layuk', 'jenis' => 'tongkonan', 'harga' => 650000, 'status' => 'tersedia', 'gambar' => null,
                    'deskripsi' => 'Rumah adat utama dengan ukiran pa\'ssura\' asli. Muat 6 orang, kasur lantai, selimut tebal, dan kamar mandi bersama.', 'created_at' => $now, 'updated_at' => $now],
                ['nama_unit' => 'Tongkonan Batu A\'riri', 'jenis' => 'tongkonan', 'harga' => 650000, 'status' => 'tersedia', 'gambar' => null,
                    'deskripsi' => 'Tongkonan di sisi barat kompleks, menghadap sawah. Muat 5 orang.', 'created_at' => $now, 'updated_at' => $now],
                ['nama_unit' => 'Alang Sura\'', 'jenis' => 'lumbung', 'harga' => 250000, 'status' => 'tersedia', 'gambar' => null,
                    'deskripsi' => 'Lumbung padi berukir yang diubah menjadi kamar untuk 2 orang. Cocok untuk pasangan.', 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        $kupon = $this->db->table('kupon');

        if ($kupon->where('kode', 'TORAJA10')->countAllResults() === 0) {
            $kupon->insert([
                'kode' => 'TORAJA10', 'tipe' => 'persen', 'nilai' => 10, 'status' => 'aktif',
                'tanggal_mulai' => date('Y-m-01'), 'tanggal_selesai' => date('Y-12-31'),
                'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
