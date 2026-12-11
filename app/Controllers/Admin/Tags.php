<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;

class Tags extends BaseController
{
    public function index()
    {
        $rows = db_connect()->query(
            'SELECT t.*, COUNT(DISTINCT p.id) AS total
             FROM tags t
             LEFT JOIN post_tags pt ON pt.tag_id = t.id
             LEFT JOIN posts p ON p.id = pt.post_id AND p.status != ?
             GROUP BY t.id
             ORDER BY t.name',
            ['trash']
        )->getResultArray();

        return view('admin/tags/index', ['title' => 'Tag Berita', 'rows' => $rows]);
    }

    public function store()
    {
        helper('url');
        $name = trim((string) $this->request->getPost('name'));
        if ($name === '' || mb_strlen($name) > 100) {
            return redirect()->back()->withInput()->with('error', 'Nama tag wajib diisi (maks. 100 karakter).');
        }

        $db = db_connect();
        $baseSlug = url_title($name, '-', true) ?: 'tag';
        $baseSlug = mb_substr($baseSlug, 0, 120);
        $slug = $baseSlug;
        for ($suffix = 2; $db->table('tags')->where('slug', $slug)->countAllResults() > 0; $suffix++) {
            $ending = '-' . $suffix;
            $slug = mb_substr($baseSlug, 0, 120 - mb_strlen($ending)) . $ending;
        }

        if (! $db->table('tags')->insert([
            'name' => $name,
            'slug' => $slug,
            'created_at' => date('Y-m-d H:i:s'),
        ])) {
            return redirect()->back()->withInput()->with('error', 'Tag tidak dapat disimpan.');
        }

        (new ActivityLogModel())->record((int) session('userId'), 'tag_created', 'posts', 'Membuat tag: ' . $name);

        return redirect()->to('/admin/tags')->with('success', 'Tag berhasil ditambahkan.');
    }

    public function delete(int $id)
    {
        $db = db_connect();
        $tag = $db->table('tags')->where('id', $id)->get()->getRowArray();
        if (! $tag) {
            return redirect()->to('/admin/tags')->with('error', 'Tag tidak ditemukan.');
        }
        if (! $db->table('tags')->where('id', $id)->delete()) {
            return redirect()->back()->with('error', 'Tag tidak dapat dihapus.');
        }

        (new ActivityLogModel())->record((int) session('userId'), 'tag_deleted', 'posts', 'Menghapus tag: ' . $tag['name']);

        return redirect()->to('/admin/tags')->with('success', 'Tag dihapus dari daftar dan berita terkait.');
    }
}
