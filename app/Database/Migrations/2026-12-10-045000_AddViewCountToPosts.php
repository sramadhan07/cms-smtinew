<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddViewCountToPosts extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('posts') && ! $this->db->fieldExists('view_count', 'posts')) {
            $this->forge->addColumn('posts', [
                'view_count' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('posts') && $this->db->fieldExists('view_count', 'posts')) {
            $this->forge->dropColumn('posts', 'view_count');
        }
    }
}
