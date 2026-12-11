<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Menyederhanakan role menjadi 2: Super Admin dan Pengelola/Editor.
 * Pengguna dari role lain dipindahkan ke Pengelola/Editor.
 */
class ReduceToTwoRoles extends Migration
{
    public function up()
    {
        $db  = $this->db;
        $now = date('Y-m-d H:i:s');

        $editor = $db->table('roles')->where('slug', 'editor')->get()->getRowArray();
        if ($editor) {
            $editorId = (int) $editor['id'];
            $db->table('roles')->where('id', $editorId)->update([
                'name' => 'Pengelola / Editor', 'description' => 'Mengelola, menyunting, dan menerbitkan konten website', 'updated_at' => $now,
            ]);
        } else {
            $db->table('roles')->insert(['name' => 'Pengelola / Editor', 'slug' => 'editor',
                'description' => 'Mengelola, menyunting, dan menerbitkan konten website', 'created_at' => $now, 'updated_at' => $now]);
            $editorId = (int) $db->insertID();
        }

        $extra = array_column($db->table('roles')->whereNotIn('slug', ['super-admin', 'editor'])->get()->getResultArray(), 'id');
        if ($extra) {
            foreach ($db->table('user_roles')->whereIn('role_id', $extra)->get()->getResultArray() as $ur) {
                $has = $db->table('user_roles')->where(['user_id' => $ur['user_id'], 'role_id' => $editorId])->countAllResults();
                if (! $has) {
                    $db->table('user_roles')->insert(['user_id' => $ur['user_id'], 'role_id' => $editorId]);
                }
            }
            $db->table('user_roles')->whereIn('role_id', $extra)->delete();
            $db->table('role_permissions')->whereIn('role_id', $extra)->delete();
            $db->table('roles')->whereIn('id', $extra)->delete();
        }

        // Hak akses Pengelola/Editor: konten saja. Pengguna, log, backup, pengaturan, tampilan = Super Admin.
        $content = ['posts', 'pages', 'announcements', 'events', 'achievements', 'media', 'school_profile', 'navigation', 'services', 'ppid', 'seo'];
        $actions = ['view', 'create', 'edit', 'delete', 'publish'];
        $extraOk = ['dashboard.view', 'statistics.view', 'notifications.view'];

        $db->table('role_permissions')->where('role_id', $editorId)->delete();
        foreach ($db->table('permissions')->get()->getResultArray() as $p) {
            [$mod, $act] = explode('.', $p['slug']) + [1 => ''];
            if ((in_array($mod, $content, true) && in_array($act, $actions, true)) || in_array($p['slug'], $extraOk, true)) {
                $db->table('role_permissions')->insert(['role_id' => $editorId, 'permission_id' => $p['id']]);
            }
        }
    }

    public function down()
    {
        // Role yang dihapus tidak dikembalikan.
    }
}
