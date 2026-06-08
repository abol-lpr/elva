<?php

namespace Modules\File\app\Services\Uploader;

use Illuminate\Http\UploadedFile;
use Modules\File\app\Repositories\FileRepository;

class Uploader
{
    protected StorageManager $storageManager;

    public function __construct(StorageManager $storageManager)
    {
        $this->storageManager = $storageManager;
    }

    public function uploadFromRequest(UploadedFile $file , bool $isPrivate = false ,): array
    {

        $fileName = time() . '_' . $file->getClientOriginalName();
        $mime = $file->getClientMimeType() ?? $file->getMimeType();
        $type = $this->getType($mime);
        $size = $file->getSize();

        try {
            $file_path = $this->storageManager->putFile($fileName, $file, $type, $isPrivate);
            FileRepository::store($fileName, $type, $isPrivate, $size);

            return [
                'success' => true,
                'fileName' => $fileName,
                'filePath' => $file_path,
            ];

        } catch (\Throwable $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }

    }

    public function uploadRaw(string $content, string $fileName, bool $isPrivate = true, string $mimeType = 'application/octet-stream'): array
    {
        if (!pathinfo($fileName, PATHINFO_EXTENSION)) {
            $ext = $this->extensionFromMime($mimeType);
            if ($ext) {
                $fileName = $fileName . '.' . $ext;
            }
        }

        $fileName = time() . '_' . $fileName;
        $type = $this->getType($mimeType);
        $size = strlen($content);

        try {
            $path = $this->storageManager->putContent($fileName, $content, $type, $isPrivate);
            FileRepository::store($fileName, $type, $isPrivate, $size);

            return [
                'success' => true,
                'fileName' => $fileName,
                'path' => $path,
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    private function getType(string $mimeType): string
    {
        $mimeType = strtolower($mimeType);

        if (str_contains($mimeType, 'image/')) {
            return 'image';
        }

        if (str_contains($mimeType, 'video/')) {
            return 'video';
        }

        if ($mimeType === 'application/pdf') {
            return 'document';
        }

        if (in_array($mimeType, ['application/zip', 'application/x-rar-compressed', 'application/x-zip-compressed'])) {
            return 'archive';
        }

        return 'other';
    }

    private function extensionFromMime(string $mime): ?string
    {
        $map = [
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'application/zip' => 'zip',
            'application/x-rar-compressed' => 'rar',
        ];

        return $map[$mime] ?? null;
    }
}
