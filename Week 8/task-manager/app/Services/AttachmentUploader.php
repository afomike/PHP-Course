<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

class AttachmentUploader
{
    private const int MAX_BYTES = 2_097_152;
    private const array ALLOWED_MIME = [
        'image/jpeg',
        'image/png',
        'application/pdf',
    ];

    /** @param array<string, mixed> $file */
    public function upload(array $file, string $targetDir): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('File upload failed.');
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > self::MAX_BYTES) {
            throw new RuntimeException('File size must be between 1 byte and 2 MB.');
        }

        $tmpName = (string) ($file['tmp_name'] ?? '');
        if (!is_uploaded_file($tmpName)) {
            throw new RuntimeException('Invalid uploaded file.');
        }

        $mime = mime_content_type($tmpName) ?: '';
        if (!in_array($mime, self::ALLOWED_MIME, true)) {
            throw new RuntimeException('Unsupported file type.');
        }

        $extension = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'application/pdf' => 'pdf',
        };
        $filename = bin2hex(random_bytes(12)) . '.' . $extension;

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $destination = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($tmpName, $destination)) {
            throw new RuntimeException('Could not save uploaded file.');
        }

        return $filename;
    }
}
