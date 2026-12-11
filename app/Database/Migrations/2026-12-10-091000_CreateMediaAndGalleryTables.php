<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMediaAndGalleryTables extends Migration
{
    public function up()
    {
        $options = ['ENGINE' => 'InnoDB', 'DEFAULT CHARSET' => 'utf8mb4'];
        $id = ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true];

        $this->forge->addField([
            'id' => $id,
            'file_name' => ['type' => 'VARCHAR', 'constraint' => 190],
            'original_name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'mime_type' => ['type' => 'VARCHAR', 'constraint' => 100],
            'file_size' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'alt_text' => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
            'caption' => ['type' => 'TEXT', 'null' => true],
            'uploaded_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME'],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('file_name');
        $this->forge->addKey('mime_type');
        $this->forge->addKey('created_at');
        $this->forge->addForeignKey('uploaded_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('media_assets', true, $options);

        $this->forge->addField([
            'id' => $id,
            'title' => ['type' => 'VARCHAR', 'constraint' => 200],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 220],
            'description' => ['type' => 'TEXT', 'null' => true],
            'status' => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'draft'],
            'created_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME'],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('gallery_albums', true, $options);

        $this->forge->addField([
            'id' => $id,
            'album_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'media_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'sort_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['album_id', 'media_id']);
        $this->forge->addForeignKey('album_id', 'gallery_albums', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('media_id', 'media_assets', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('gallery_items', true, $options);
    }

    public function down()
    {
        $this->forge->dropTable('gallery_items', true);
        $this->forge->dropTable('gallery_albums', true);
        $this->forge->dropTable('media_assets', true);
    }
}
