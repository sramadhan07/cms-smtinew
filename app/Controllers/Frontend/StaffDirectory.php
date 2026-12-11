<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;

class StaffDirectory extends BaseController
{
    public function organization()
    {
        return $this->renderPage(
            'Struktur Organisasi',
            'Pimpinan sekolah, guru, wali kelas, dan tenaga tata usaha SMK SMTI Banda Aceh.',
            ['leadership', 'teachers', 'admin_staff']
        );
    }

    public function teachers()
    {
        return $this->renderPage(
            'Guru & Wali Kelas',
            'Kenali guru dan wali kelas SMK SMTI Banda Aceh.',
            ['teachers']
        );
    }

    public function administrativeStaff()
    {
        return $this->renderPage(
            'Staf Tata Usaha',
            'Tenaga administrasi dan layanan tata usaha SMK SMTI Banda Aceh.',
            ['admin_staff']
        );
    }

    private function renderPage(string $title, string $description, array $sectionKeys)
    {
        $groups = [
            'leadership' => ['title' => 'Kepala Sekolah & KTU', 'rows' => []],
            'teachers' => ['title' => 'Guru & Wali Kelas', 'rows' => []],
            'admin_staff' => ['title' => 'Staf Tata Usaha', 'rows' => []],
        ];
        $db = db_connect();
        $staffTableAvailable = $db->tableExists('staff_directory');
        if ($staffTableAvailable) {
            foreach ($sectionKeys as $sectionKey) {
                $groups[$sectionKey]['rows'] = $db->table('staff_directory')
                    ->where('section_key', $sectionKey)
                    ->where('status', 'publish')
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get()
                    ->getResultArray();
            }
        }
        $selectedGroups = [];
        foreach ($sectionKeys as $sectionKey) {
            $selectedGroups[$sectionKey] = $groups[$sectionKey];
        }

        return view('frontend/staff_directory', [
            'title' => $title,
            'desc' => $description,
            'groups' => $selectedGroups,
            'staffTableAvailable' => $staffTableAvailable,
        ]);
    }
}
