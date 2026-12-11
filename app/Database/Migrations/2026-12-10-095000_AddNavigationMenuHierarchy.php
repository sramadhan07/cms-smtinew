<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNavigationMenuHierarchy extends Migration
{
    public function up()
    {
        $this->forge->addColumn('navigation_items', [
            'parent_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'after' => 'id'],
        ]);

        $db = $this->db;
        $now = date('Y-m-d H:i:s');
        foreach ([
            [
                'label' => 'Profil Sekolah',
                'url' => '#',
                'sort_order' => 1,
                'children' => [
                    ['Visi, Misi & Tujuan', '/visi-misi-tujuan', 1],
                    ['Sejarah & Tugas Fungsi', '/sejarah-tugas-fungsi', 2],
                    ['Struktur Organisasi & Profil Pimpinan', '/struktur-organisasi', 3],
                    ['Akreditasi & Prestasi Sekolah', '/akreditasi-prestasi-sekolah', 4],
                ],
            ],
            [
                'label' => 'Program Keahlian',
                'url' => '#',
                'sort_order' => 2,
                'children' => [
                    ['Teknik Kimia Industri', '/keahlian/teknik-kimia-industri', 1],
                    ['Analisis Pengujian Laboratorium', '/keahlian/analisis-pengujian-laboratorium', 2],
                    ['Teknik Mekanik Industri', '/keahlian/teknik-mekanik-industri', 3],
                ],
            ],
        ] as $menu) {
            $parent = $db->table('navigation_items')
                ->where('label', $menu['label'])
                ->where('parent_id', null)
                ->get()
                ->getRowArray();
            if ($parent === null) {
                $db->table('navigation_items')->insert([
                    'label' => $menu['label'],
                    'url' => $menu['url'],
                    'target_blank' => 0,
                    'sort_order' => $menu['sort_order'],
                    'status' => 'publish',
                    'created_at' => $now,
                ]);
                $parentId = (int) $db->insertID();
            } else {
                $parentId = (int) $parent['id'];
            }
            foreach ($menu['children'] as [$label, $url, $sortOrder]) {
                $exists = $db->table('navigation_items')
                    ->where('parent_id', $parentId)
                    ->where('label', $label)
                    ->countAllResults() > 0;
                if ($exists) {
                    continue;
                }
                $db->table('navigation_items')->insert([
                    'parent_id' => $parentId,
                    'label' => $label,
                    'url' => $url,
                    'target_blank' => 0,
                    'sort_order' => $sortOrder,
                    'status' => 'publish',
                    'created_at' => $now,
                ]);
            }
        }
    }

    public function down()
    {
        $this->forge->dropColumn('navigation_items', 'parent_id');
    }
}
