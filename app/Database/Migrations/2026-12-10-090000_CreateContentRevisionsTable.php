<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateContentRevisionsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'content_type' => ['type' => 'VARCHAR', 'constraint' => 20],
            'content_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'snapshot'     => ['type' => 'LONGTEXT'],
            'created_at'   => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['content_type', 'content_id', 'created_at']);
        $this->forge->createTable('content_revisions', true, ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4']);
    }

    public function down()
    {
        $this->forge->dropTable('content_revisions', true);
    }
}
