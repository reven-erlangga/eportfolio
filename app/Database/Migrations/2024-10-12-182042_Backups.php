<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Backups extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'backup_id' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'backup_file_path' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'created_by' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
        ]);
        $this->forge->addKey('backup_id', true);
        $this->forge->createTable('backups');
    }

    public function down()
    {
        $this->forge->dropTable('backups');
    }
}
