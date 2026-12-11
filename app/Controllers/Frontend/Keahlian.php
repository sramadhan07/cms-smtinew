<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Keahlian extends BaseController
{
    private const KEAHLIAN = [
        'teknik-kimia-industri' => [
            'title' => 'Teknik Kimia Industri',
            'description' => 'Keahlian yang mempelajari proses produksi industri kimia, pengoperasian peralatan proses, pengendalian mutu, dan keselamatan kerja.',
        ],
        'analisis-pengujian-laboratorium' => [
            'title' => 'Analisis Pengujian Laboratorium',
            'description' => 'Keahlian yang berfokus pada penyiapan sampel, teknik analisis dan pengujian, pengendalian mutu, serta keselamatan kerja laboratorium.',
        ],
        'teknik-mekanik-industri' => [
            'title' => 'Teknik Mekanik Industri',
            'description' => 'Keahlian yang mempelajari gambar teknik, proses manufaktur, perawatan mesin, fabrikasi, dan keselamatan kerja industri.',
        ],
    ];

    public function show(string $slug)
    {
        if (! isset(self::KEAHLIAN[$slug])) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('frontend/keahlian/' . $slug, self::KEAHLIAN[$slug]);
    }
}
