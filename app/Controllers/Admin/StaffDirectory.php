<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use RuntimeException;

class StaffDirectory extends BaseController
{
    private const SECTIONS = [
        'kepala-ktu' => ['key' => 'leadership', 'title' => 'Kepala Sekolah & KTU'],
        'guru-wali-kelas' => ['key' => 'teachers', 'title' => 'Guru & Wali Kelas'],
        'staf-tata-usaha' => ['key' => 'admin_staff', 'title' => 'Staf Tata Usaha'],
    ];

    public function index(string $slug)
    {
        $section = $this->section($slug);
        $rows = db_connect()->table('staff_directory')
            ->where('section_key', $section['key'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->getResultArray();

        return view('admin/sdm/index', [
            'title' => $section['title'],
            'section' => $section,
            'slug' => $slug,
            'rows' => $rows,
        ]);
    }

    public function create(string $slug)
    {
        $section = $this->section($slug);

        return view('admin/sdm/form', [
            'title' => 'Tambah ' . $section['title'],
            'section' => $section,
            'slug' => $slug,
            'row' => null,
        ]);
    }

    public function store(string $slug)
    {
        $section = $this->section($slug);
        if (! $this->validateRequest()) {
            return redirect()->back()->withInput()->with('error', $this->validationMessage());
        }
        if ($this->request->getPost('status') === 'publish' && ! can('school_profile.publish')) {
            return redirect()->back()->withInput()->with('error', 'Anda tidak memiliki izin untuk memublikasikan data SDM.');
        }

        try {
            $photo = $this->storePhoto();
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        $data = $this->collect($section);
        $data['photo_path'] = $photo;
        $data['created_at'] = date('Y-m-d H:i:s');
        if (! db_connect()->table('staff_directory')->insert($data)) {
            $this->removePhoto($photo);

            return redirect()->back()->withInput()->with('error', 'Data SDM tidak dapat disimpan.');
        }

        (new ActivityLogModel())->record(
            (int) session('userId'),
            'staff_profile_created',
            'school_profile',
            'Menambahkan ' . $data['position'] . ': ' . $data['name']
        );

        return redirect()->to('/admin/sdm/' . $slug)->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit(string $slug, int $id)
    {
        $section = $this->section($slug);
        $row = db_connect()->table('staff_directory')
            ->where('id', $id)
            ->where('section_key', $section['key'])
            ->get()
            ->getRowArray();
        if (! $row) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/sdm/form', [
            'title' => 'Ubah Data - ' . $section['title'],
            'section' => $section,
            'slug' => $slug,
            'row' => $row,
        ]);
    }

    public function update(string $slug, int $id)
    {
        $section = $this->section($slug);
        $db = db_connect();
        $row = $db->table('staff_directory')
            ->where('id', $id)
            ->where('section_key', $section['key'])
            ->get()
            ->getRowArray();
        if (! $row) {
            throw PageNotFoundException::forPageNotFound();
        }
        if (! $this->validateRequest()) {
            return redirect()->back()->withInput()->with('error', $this->validationMessage());
        }
        if ($this->request->getPost('status') === 'publish' && ! can('school_profile.publish')) {
            return redirect()->back()->withInput()->with('error', 'Anda tidak memiliki izin untuk memublikasikan data SDM.');
        }

        try {
            $photo = $this->storePhoto();
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        $data = $this->collect($section);
        $data['updated_at'] = date('Y-m-d H:i:s');
        if ($photo !== null) {
            $data['photo_path'] = $photo;
        }
        if (! $db->table('staff_directory')->where('id', $id)->update($data)) {
            $this->removePhoto($photo);

            return redirect()->back()->withInput()->with('error', 'Perubahan data SDM tidak dapat disimpan.');
        }
        if ($photo !== null && $row['photo_path'] !== null) {
            $this->removePhoto((string) $row['photo_path']);
        }

        (new ActivityLogModel())->record(
            (int) session('userId'),
            'staff_profile_updated',
            'school_profile',
            'Memperbarui ' . $data['position'] . ': ' . $data['name']
        );

        return redirect()->to('/admin/sdm/' . $slug)->with('success', 'Perubahan berhasil disimpan.');
    }

    public function delete(string $slug, int $id)
    {
        $section = $this->section($slug);
        $db = db_connect();
        $row = $db->table('staff_directory')
            ->where('id', $id)
            ->where('section_key', $section['key'])
            ->get()
            ->getRowArray();
        if (! $row) {
            return redirect()->to('/admin/sdm/' . $slug)->with('error', 'Data SDM tidak ditemukan.');
        }
        if (! $db->table('staff_directory')->where('id', $id)->delete()) {
            return redirect()->back()->with('error', 'Data SDM tidak dapat dihapus.');
        }
        if ($row['photo_path'] !== null) {
            $this->removePhoto((string) $row['photo_path']);
        }

        (new ActivityLogModel())->record(
            (int) session('userId'),
            'staff_profile_deleted',
            'school_profile',
            'Menghapus ' . $row['position'] . ': ' . $row['name']
        );

        return redirect()->to('/admin/sdm/' . $slug)->with('success', 'Data berhasil dihapus.');
    }

    private function section(string $slug): array
    {
        if (! isset(self::SECTIONS[$slug])) {
            throw PageNotFoundException::forPageNotFound();
        }

        return self::SECTIONS[$slug];
    }

    private function validateRequest(): bool
    {
        $rules = [
            'name' => 'required|max_length[150]',
            'position' => 'required|max_length[150]',
            'subject' => 'permit_empty|max_length[150]',
            'homeroom_class' => 'permit_empty|max_length[50]',
            'bio' => 'permit_empty|max_length[5000]',
            'sort_order' => 'permit_empty|integer|greater_than_equal_to[0]',
            'status' => 'required|in_list[draft,publish]',
        ];
        $file = $this->request->getFile('photo');
        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['photo'] = 'uploaded[photo]|is_image[photo]|mime_in[photo,image/jpeg,image/png,image/webp]|max_size[photo,5120]';
        }

        return $this->validate($rules);
    }

    private function validationMessage(): string
    {
        $errors = $this->validator->getErrors();

        return $errors === [] ? 'Periksa kembali data yang dimasukkan.' : (string) reset($errors);
    }

    private function collect(array $section): array
    {
        $status = (string) $this->request->getPost('status');

        $teacherFields = $section['key'] === 'teachers';

        return [
            'section_key' => $section['key'],
            'name' => trim((string) $this->request->getPost('name')),
            'position' => trim((string) $this->request->getPost('position')),
            'subject' => $teacherFields ? trim((string) $this->request->getPost('subject')) : null,
            'homeroom_class' => $teacherFields ? trim((string) $this->request->getPost('homeroom_class')) : null,
            'bio' => trim((string) $this->request->getPost('bio')),
            'sort_order' => max(0, (int) $this->request->getPost('sort_order')),
            'status' => $status,
        ];
    }

    private function storePhoto(): ?string
    {
        $file = $this->request->getFile('photo');
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (! $file->isValid() || $file->hasMoved()) {
            throw new RuntimeException('File foto tidak valid.');
        }

        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $mime = $file->getMimeType();
        if (! isset($extensions[$mime])) {
            throw new RuntimeException('Foto harus berformat JPG, PNG, atau WebP.');
        }

        $directory = rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'staff';
        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException('Folder foto SDM tidak dapat dibuat.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        $file->move($directory, $filename);

        return 'staff/' . $filename;
    }

    private function removePhoto(?string $relativePath): void
    {
        if ($relativePath === null || ! str_starts_with($relativePath, 'staff/')) {
            return;
        }
        $filename = substr($relativePath, strlen('staff/'));
        if ($filename === '' || basename($filename) !== $filename) {
            log_message('warning', 'Invalid staff photo path skipped during cleanup.');

            return;
        }

        $path = rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'staff' . DIRECTORY_SEPARATOR . $filename;
        if (is_file($path) && ! unlink($path)) {
            log_message('warning', 'Could not remove staff photo during cleanup.');
        }
    }
}
