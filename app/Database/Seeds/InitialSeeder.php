<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Cegah seeding ganda
        if ($this->db->table('roles')->countAllResults() > 0) {
            echo "Seeder dilewati: data role sudah ada.\n";
            return;
        }

        $this->db->transStart();

        // 1. Role sesuai blueprint
        $roles = [
            ['Super Admin',        'super-admin', 'Akses seluruh sistem'],
            ['Pengelola / Editor', 'editor',      'Mengelola, menyunting, dan menerbitkan konten website'],
        ];
        foreach ($roles as [$name, $slug, $desc]) {
            $this->db->table('roles')->insert([
                'name' => $name, 'slug' => $slug, 'description' => $desc,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // 2. Permission: modul x tindakan
        $modules = [
            'dashboard', 'posts', 'pages', 'announcements', 'events', 'achievements',
            'media', 'school_profile', 'appearance', 'navigation', 'services',
            'ppid', 'seo', 'statistics', 'users', 'notifications', 'logs', 'backup', 'settings',
        ];
        $actions = ['view', 'create', 'edit', 'delete', 'publish', 'approve', 'export', 'manage'];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                $this->db->table('permissions')->insert([
                    'module'      => $module,
                    'name'        => ucfirst($action) . ' ' . $module,
                    'slug'        => $module . '.' . $action,
                    'description' => null,
                ]);
            }
        }

        // 3. Super Admin mendapat semua permission
        $superRoleId = $this->db->table('roles')->where('slug', 'super-admin')->get()->getRow()->id;
        foreach ($this->db->table('permissions')->select('id')->get()->getResult() as $p) {
            $this->db->table('role_permissions')->insert([
                'role_id' => $superRoleId, 'permission_id' => $p->id,
            ]);
        }

        // Pengelola/Editor: hanya modul konten
        $editorId = $this->db->table('roles')->where('slug', 'editor')->get()->getRow()->id;
        $content  = ['posts', 'pages', 'announcements', 'events', 'achievements', 'media', 'school_profile', 'navigation', 'services', 'ppid', 'seo'];
        $okActs   = ['view', 'create', 'edit', 'delete', 'publish'];
        $okExtra  = ['dashboard.view', 'statistics.view', 'notifications.view'];
        foreach ($this->db->table('permissions')->get()->getResult() as $p) {
            if ((in_array($p->module, $content, true) && in_array(explode('.', $p->slug)[1], $okActs, true)) || in_array($p->slug, $okExtra, true)) {
                $this->db->table('role_permissions')->insert(['role_id' => $editorId, 'permission_id' => $p->id]);
            }
        }

        // 4. Akun Super Admin awal
        $this->db->table('users')->insert([
            'name'          => 'Super Admin',
            'username'      => 'superadmin',
            'email'         => 'admin@smtiaceh.local',
            'password_hash' => password_hash('Admin#12345', PASSWORD_DEFAULT),
            'status'        => 'active',
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
        $userId = $this->db->insertID();
        $this->db->table('user_roles')->insert(['user_id' => $userId, 'role_id' => $superRoleId]);

        $this->db->transComplete();

        echo $this->db->transStatus() ? "Seeder berhasil.\n" : "Seeder GAGAL.\n";
    }
}