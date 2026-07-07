<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKendaraanTable extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id'          => ['type' => 'INT', 'constraint' => 11, 'auto_increment' => true],
        'nama'        => ['type' => 'VARCHAR', 'constraint' => 255],
        'harga'       => ['type' => 'INT', 'constraint' => 11],
        'deskripsi'   => ['type' => 'TEXT', 'null' => true],
        'foto'        => ['type' => 'VARCHAR', 'constraint' => 255],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->createTable('kendaraan');
}

public function down()
{
    $this->forge->dropTable('kendaraan');
}
}
