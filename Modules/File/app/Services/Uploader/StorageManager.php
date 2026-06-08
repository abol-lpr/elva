<?php

namespace Modules\File\app\Services\Uploader;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class StorageManager
{
    public function putFile(string $fileName, UploadedFile $file, string $type, bool $isPrivate): string
    {
        $path = $this->directoryPrefix($type, $fileName);
        $this->disk($isPrivate)->putFileAs($path , $file, $fileName);
        return $path;
    }

    public function putContent(string $fileName, string $content, string $type, bool $isPrivate): string
    {
        $path = $this->directoryPrefix($type, $fileName);
        $this->disk($isPrivate)->put($path, $content);
        return $path;
    }

    public function downloadFile(bool $isPrivate, string $name, string $type)
    {
        return $this->disk($isPrivate)->download($this->directoryPrefix($type, $name));
    }

    public function deleteFile(bool $isPrivate, string $name, string $type): bool
    {
        return $this->disk($isPrivate)->delete($this->directoryPrefix($type, $name));
    }

    private function directoryPrefix(string $type, string $name): string
    {
        return trim($type, '/') . '/' . $name;
    }

    private function disk(bool $isPrivate)
    {
        return $isPrivate ? Storage::disk('private') : Storage::disk('public');
    }
}
