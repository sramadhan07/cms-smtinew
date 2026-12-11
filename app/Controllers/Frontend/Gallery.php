<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;

class Gallery extends BaseController
{
    public function index()
    {
        $albums = db_connect()->table('gallery_albums a')
            ->select('a.*, COUNT(gi.id) AS photo_count, (SELECT m2.file_name FROM gallery_items gi2 JOIN media_assets m2 ON m2.id = gi2.media_id WHERE gi2.album_id = a.id ORDER BY gi2.id LIMIT 1) AS cover_file', false)
            ->join('gallery_items gi', 'gi.album_id = a.id', 'left')
            ->join('media_assets m', 'm.id = gi.media_id', 'left')
            ->where('a.status', 'publish')
            ->groupBy('a.id')
            ->orderBy('a.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('frontend/gallery_index', [
            'title' => 'Galeri Kegiatan',
            'albums' => $albums,
        ]);
    }

    public function show(string $slug)
    {
        $db = db_connect();
        $album = $db->table('gallery_albums')
            ->where('slug', $slug)
            ->where('status', 'publish')
            ->get()
            ->getRowArray();

        if (! $album) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $photos = $db->table('gallery_items gi')
            ->select('m.file_name, m.alt_text, m.caption')
            ->join('media_assets m', 'm.id = gi.media_id')
            ->where('gi.album_id', $album['id'])
            ->orderBy('gi.sort_order')
            ->orderBy('gi.id')
            ->get()
            ->getResultArray();

        return view('frontend/gallery_show', [
            'title' => $album['title'],
            'album' => $album,
            'photos' => $photos,
        ]);
    }
}
