<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use RuntimeException;

class MediaStorage
{
    private const MIME_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf',
    ];

    public function store(UploadedFile $file): array
    {
        if (! $file->isValid() || $file->hasMoved()) {
            throw new RuntimeException('Salah satu file unggahan tidak valid.');
        }

        $mime = $file->getMimeType();
        if (! isset(self::MIME_EXTENSIONS[$mime])) {
            throw new RuntimeException('Format file tidak didukung. Gunakan JPG, PNG, WebP, atau PDF.');
        }

        $maxBytes = $mime === 'application/pdf' ? 20 * 1024 * 1024 : 10 * 1024 * 1024;
        if ($file->getSize() > $maxBytes) {
            throw new RuntimeException($mime === 'application/pdf' ? 'Ukuran PDF maksimal 20 MB.' : 'Ukuran gambar maksimal 10 MB.');
        }

        $directory = rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'media';
        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException('Folder pustaka media tidak dapat dibuat.');
        }

        $extension = self::MIME_EXTENSIONS[$mime];
        $fileName = bin2hex(random_bytes(16)) . '.' . $extension;
        $file->move($directory, $fileName);
        $path = $directory . DIRECTORY_SEPARATOR . $fileName;

        if (str_starts_with($mime, 'image/') && $mime !== 'image/webp') {
            [$fileName, $mime, $path] = $this->convertToWebp($path, $fileName, $directory, $mime);
        }

        $originalName = preg_replace('/[\x00-\x1F\x7F]/u', '', basename($file->getClientName())) ?: 'file';
        $altText = trim(pathinfo($originalName, PATHINFO_FILENAME));

        return [
            'file_name' => $fileName,
            'original_name' => mb_substr($originalName, 0, 255),
            'mime_type' => $mime,
            'file_size' => (int) filesize($path),
            'alt_text' => mb_substr($altText, 0, 255),
        ];
    }

    private function convertToWebp(string $path, string $fileName, string $directory, string $originalMime): array
    {
        if (! extension_loaded('gd') || ! function_exists('imagewebp') || ! function_exists('imagecreatefromstring')) {
            log_message('warning', 'WebP conversion skipped because the GD WebP encoder is unavailable.');

            return [$fileName, $originalMime, $path];
        }

        $contents = file_get_contents($path);
        $image = $contents === false ? false : imagecreatefromstring($contents);
        if ($image === false) {
            log_message('warning', 'WebP conversion skipped because the uploaded image could not be decoded.');

            return [$fileName, $originalMime, $path];
        }

        if (function_exists('imagepalettetotruecolor')) {
            imagepalettetotruecolor($image);
        }
        imagealphablending($image, true);
        imagesavealpha($image, true);

        $webpName = bin2hex(random_bytes(16)) . '.webp';
        $webpPath = $directory . DIRECTORY_SEPARATOR . $webpName;
        $converted = imagewebp($image, $webpPath, 82);
        imagedestroy($image);

        if (! $converted) {
            log_message('warning', 'WebP conversion failed; original image retained.');
            if (is_file($webpPath) && ! unlink($webpPath)) {
                log_message('warning', 'Could not remove incomplete WebP file: {file}', ['file' => $webpPath]);
            }

            return [$fileName, $originalMime, $path];
        }

        if (! unlink($path)) {
            if (is_file($webpPath) && ! unlink($webpPath)) {
                log_message('warning', 'Could not remove generated WebP file: {file}', ['file' => $webpPath]);
            }
            log_message('warning', 'Original image retained because it could not be removed after WebP conversion.');

            return [$fileName, $originalMime, $path];
        }

        return [$webpName, 'image/webp', $webpPath];
    }
}
