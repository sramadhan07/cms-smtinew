<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePresentationTables extends Migration
{
    public function up()
    {
        $options = ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4'];

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'badge' => ['type' => 'VARCHAR', 'constraint' => 100],
            'title_line1' => ['type' => 'VARCHAR', 'constraint' => 150],
            'title_line2' => ['type' => 'VARCHAR', 'constraint' => 150],
            'description' => ['type' => 'TEXT'],
            'button1_text' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'button1_url' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'button2_text' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'button2_url' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'image_url' => ['type' => 'VARCHAR', 'constraint' => 500],
            'sort_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'status' => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'draft'],
            'created_at' => ['type' => 'DATETIME'],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['status', 'sort_order']);
        $this->forge->createTable('hero_slides', true, $options);

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'label' => ['type' => 'VARCHAR', 'constraint' => 100],
            'url' => ['type' => 'VARCHAR', 'constraint' => 500],
            'target_blank' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'sort_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'status' => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'draft'],
            'created_at' => ['type' => 'DATETIME'],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['status', 'sort_order']);
        $this->forge->createTable('navigation_items', true, $options);
    }

    public function down()
    {
        $this->forge->dropTable('navigation_items', true);
        $this->forge->dropTable('hero_slides', true);
    }
}
