<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Stores the Midtrans order id on each booking so payments can be matched. */
class AddOrderIdToPenyewaan extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('order_id', 'penyewaan')) {
            $this->forge->addColumn('penyewaan', [
                'order_id' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            ]);
        }

        if (! $this->db->fieldExists('dibayar_pada', 'penyewaan')) {
            $this->forge->addColumn('penyewaan', [
                'dibayar_pada' => ['type' => 'DATETIME', 'null' => true],
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropColumn('penyewaan', ['order_id', 'dibayar_pada']);
    }
}
