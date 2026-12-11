<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Users, units and bookings. Same columns as the original database, and
 * tables are only created when missing, so existing data is kept.
 */
class CreateCoreTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'       => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'username' => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'    => ['type' => 'VARCHAR', 'constraint' => 150],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'user'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users', true);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama_unit'  => ['type' => 'VARCHAR', 'constraint' => 120],
            'jenis'      => ['type' => 'VARCHAR', 'constraint' => 20],
            'harga'      => ['type' => 'INT', 'unsigned' => true],
            'deskripsi'  => ['type' => 'TEXT', 'null' => true],
            'status'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'tersedia'],
            'gambar'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('unit', true);

        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'         => ['type' => 'INT', 'unsigned' => true],
            'unit_id'         => ['type' => 'INT', 'unsigned' => true],
            'nama_penyewa'    => ['type' => 'VARCHAR', 'constraint' => 120],
            'tanggal_mulai'   => ['type' => 'DATE'],
            'tanggal_selesai' => ['type' => 'DATE'],
            'jam_mulai'       => ['type' => 'VARCHAR', 'constraint' => 5, 'null' => true],
            'jam_selesai'     => ['type' => 'VARCHAR', 'constraint' => 5, 'null' => true],
            'total_harga'     => ['type' => 'BIGINT', 'default' => 0],
            'kupon_kode'      => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'diskon'          => ['type' => 'BIGINT', 'default' => 0],
            'status'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'alasan_refund'   => ['type' => 'TEXT', 'null' => true],
            'status_refund'   => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['unit_id', 'tanggal_mulai']);
        $this->forge->addKey('user_id');
        $this->forge->createTable('penyewaan', true);
    }

    public function down()
    {
        $this->forge->dropTable('penyewaan', true);
        $this->forge->dropTable('unit', true);
        $this->forge->dropTable('users', true);
    }
}
