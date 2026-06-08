<?php

namespace Modules\File\app\Repositories;

use Modules\File\app\Models\File;

class FileRepository
{
    public static function getAll()
    {
        return File::all();
    }
    public static function store(string $fileName, string $type, bool $isPrivate = true, ?int $size = null, array $extra = []): File
    {
        $payload = array_merge([
            'name' => $fileName,
            'size' => $size,
            'type' => $type,
            'is_private' => $isPrivate ? 1 : 0,
        ], $extra);

        return File::create($payload);
    }

    public static function find($id): ?File
    {
        return File::find($id);
    }
}
