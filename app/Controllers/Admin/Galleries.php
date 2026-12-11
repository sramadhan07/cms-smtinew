<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\MediaStorage;
use App\Models\ActivityLogModel;
use RuntimeException;

class Galleries extends BaseController
{
    public function index()
    {
        $albums = db_connect()->table('gallery_albums a')
            ->select('a.*, COUNT(gi.id) AS photo_count')
            ->join('gallery_items gi', 'gi.album_id = a.id', 'left')
            ->groupBy('a.id')
            ->orderBy('a.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/galleries/index', ['title' => 'Galeri Kegiatan', 'albums' => $albums]);
    }

    public function store()
    {
        $title = trim((string) $this->request->getPost('title'));
        if ($title === '' || mb_strlen($title) > 200) {
            return redirect()->back()->withInput()->with('error', 'Judul album wajib diisi (maksimal 200 karakter).');
        }
        $description = trim((string) $this->request->getPost('description'));
        if (mb_strlen($description) > 5000) {
            return redirect()->back()->withInput()->with('error', 'Deskripsi album maksimal 5.000 karakter.');
        }

        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['draft', 'publish'], true)) {
            return redirect()->back()->withInput()->with('error', 'Status album tidak valid.');
        }
        if ($status === 'publish' && ! can('media.publish')) {
            $status = 'draft';
        }

        helper('url');
        $baseSlug = mb_substr(url_title((string) ($this->request->getPost('slug') ?: $title), '-', true) ?: 'album', 0, 220);
        $slug = $baseSlug;
        $suffix = 2;
        $db = db_connect();
        while ($db->table('gallery_albums')->where('slug', $slug)->countAllResults() > 0) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        $db->table('gallery_albums')->insert([
            'title' => $title,
            'slug' => $slug,
            'description' => $description,
            'status' => $status,
            'created_by' => (int) session('userId'),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $id = (int) $db->insertID();
        (new ActivityLogModel())->record((int) session('userId'), 'gallery_created', 'media', 'Membuat album: ' . $title);

        return redirect()->to('/admin/galleries/' . $id)->with('success', 'Album berhasil dibuat.');
    }

    public function show(int $id)
    {
        $db = db_connect();
        $album = $db->table('gallery_albums')->where('id', $id)->get()->getRowArray();
        if (! $album) {
            return redirect()->to('/admin/galleries')->with('error', 'Album tidak ditemukan.');
        }
        $photos = $db->table('gallery_items gi')
            ->select('gi.id AS item_id, m.*')
            ->join('media_assets m', 'm.id = gi.media_id')
            ->where('gi.album_id', $id)
            ->orderBy('gi.sort_order')
            ->orderBy('gi.id')
            ->get()
            ->getResultArray();

        return view('admin/galleries/show', ['title' => $album['title'], 'album' => $album, 'photos' => $photos]);
    }

    public function updateStatus(int $id)
    {
        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['draft', 'publish'], true)) {
            return redirect()->back()->with('error', 'Status album tidak valid.');
        }
        if ($status === 'publish' && ! can('media.publish')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk memublikasikan album.');
        }

        $db = db_connect();
        $updated = $db->table('gallery_albums')->where('id', $id)->update([
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        if (! $updated) {
            return redirect()->back()->with('error', 'Status album tidak dapat diperbarui.');
        }

        (new ActivityLogModel())->record((int) session('userId'), 'gallery_status_updated', 'media', 'Mengubah status album ' . $id . ' menjadi ' . $status);

        return redirect()->back()->with('success', 'Status album berhasil diperbarui.');
    }

    public function addImages(int $id)
    {
        $db = db_connect();
        $album = $db->table('gallery_albums')->where('id', $id)->get()->getRowArray();
        if (! $album) {
            return redirect()->to('/admin/galleries')->with('error', 'Album tidak ditemukan.');
        }
        $files = array_values(array_filter(
            $this->request->getFileMultiple('photos') ?? [],
            static fn ($file): bool => $file->getError() !== UPLOAD_ERR_NO_FILE
        ));
        if ($files === []) {
            return redirect()->back()->with('error', 'Pilih setidaknya satu foto.');
        }
        if (count($files) > 20) {
            return redirect()->back()->with('error', 'Unggah maksimal 20 foto dalam satu kali proses.');
        }
        foreach ($files as $file) {
            if (! str_starts_with((string) $file->getMimeType(), 'image/')) {
                return redirect()->back()->with('error', 'Galeri hanya menerima file gambar JPG, PNG, atau WebP.');
            }
        }

        $db->transBegin();
        $storedPaths = [];
        try {
            $storage = new MediaStorage();
            foreach ($files as $file) {
                $asset = $storage->store($file);
                $path = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'media' . DIRECTORY_SEPARATOR . $asset['file_name'];
                $storedPaths[] = $path;
                $asset['uploaded_by'] = (int) session('userId');
                $asset['created_at'] = date('Y-m-d H:i:s');
                if (! $db->table('media_assets')->insert($asset)) {
                    throw new RuntimeException('Metadata foto gagal disimpan.');
                }
                $mediaId = (int) $db->insertID();
                if (! $db->table('gallery_items')->insert([
                    'album_id' => $id,
                    'media_id' => $mediaId,
                    'sort_order' => 0,
                    'created_at' => date('Y-m-d H:i:s'),
                ])) {
                    throw new RuntimeException('Foto gagal ditambahkan ke album.');
                }
            }
        } catch (RuntimeException $e) {
            $db->transRollback();
            foreach ($storedPaths as $path) {
                if (is_file($path) && ! unlink($path)) {
                    log_message('warning', 'Failed to remove gallery image after rollback: {file}', ['file' => $path]);
                }
            }
            return redirect()->back()->with('error', $e->getMessage());
        }

        if (! $db->transStatus()) {
            $db->transRollback();
            foreach ($storedPaths as $path) {
                if (is_file($path) && ! unlink($path)) {
                    log_message('warning', 'Failed to remove gallery image after failed transaction: {file}', ['file' => $path]);
                }
            }
            return redirect()->back()->with('error', 'Unggah foto dibatalkan karena data album gagal disimpan.');
        }
        $db->transCommit();

        (new ActivityLogModel())->record((int) session('userId'), 'gallery_photos_added', 'media', 'Menambahkan ' . count($files) . ' foto ke album ' . $album['title']);

        return redirect()->back()->with('success', count($files) . ' foto berhasil ditambahkan.');
    }

    public function removePhoto(int $id, int $itemId)
    {
        $db = db_connect();
        $deleted = $db->table('gallery_items')->where('id', $itemId)->where('album_id', $id)->delete();
        if (! $deleted) {
            return redirect()->back()->with('error', 'Foto tidak ditemukan pada album ini.');
        }

        (new ActivityLogModel())->record((int) session('userId'), 'gallery_photo_removed', 'media', 'Menghapus tautan foto dari album ' . $id);

        return redirect()->back()->with('success', 'Foto dilepas dari album. File tetap tersedia di Media Library.');
    }

    public function delete(int $id)
    {
        $db = db_connect();
        $album = $db->table('gallery_albums')->where('id', $id)->get()->getRowArray();
        if (! $album) {
            return redirect()->to('/admin/galleries')->with('error', 'Album tidak ditemukan.');
        }
        if (! $db->table('gallery_albums')->where('id', $id)->delete()) {
            return redirect()->back()->with('error', 'Album tidak dapat dihapus.');
        }

        (new ActivityLogModel())->record((int) session('userId'), 'gallery_deleted', 'media', 'Menghapus album ' . $album['title']);

        return redirect()->to('/admin/galleries')->with('success', 'Album dihapus. File foto tetap tersedia di Media Library.');
    }
}
