<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKuponTable extends Migration
{
public function up()
{
    $this->forge->addField([
        'id'              => ['type' => 'INT', 'auto_increment' => true],
        'kode'            => ['type' => 'VARCHAR', 'constraint' => 50],
        'tipe'            => ['type' => 'ENUM', 'constraint' => ['persen', 'rupiah']],
        'nilai'           => ['type' => 'INT'],
        'status'          => ['type' => 'ENUM', 'constraint' => ['aktif', 'nonaktif'], 'default' => 'aktif'],
        'tanggal_mulai'   => ['type' => 'DATE'],
        'tanggal_selesai' => ['type' => 'DATE'],
        'created_at'      => ['type' => 'DATETIME', 'null' => true],
        'updated_at'      => ['type' => 'DATETIME', 'null' => true],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->createTable('kupon');
}

public function down()
{
    $this->forge->dropTable('kupon');
}

}
