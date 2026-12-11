<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddThumbnailToPosts extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('posts') && ! $this->db->fieldExists('thumbnail', 'posts')) {
            $this->forge->addColumn('posts', [
                'thumbnail' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            ]);
        }
    }

    public function down()
    {
        // Existing databases may already contain thumbnail values, so rollback
        // must not delete user-uploaded image references.
    }
}
