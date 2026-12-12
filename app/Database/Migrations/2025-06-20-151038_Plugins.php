<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Plugins extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'plugin_id' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'plugin_key' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => false,
            ],
            'status' => [
                'type' => 'INT',
                'default' => 0,
                'null' => true,
            ],
            'update_available' => [
                'type' => 'INT',
                'default' => 0,
                'null' => true,
            ],
            'load' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => true,
            ],
            'created_by' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => true,
            ],
            'updated_by' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => true,
            ],
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
        ]);
        $this->forge->addKey('plugin_id', true);

        $this->forge->createTable('plugins');
    }

    public function down()
    {
        $this->forge->dropTable('plugins');
    }
}
