<?php

namespace Modules\File\app\Http\Controllers;

use Modules\File\app\Http\Requests\FileRequest;
use Modules\File\app\Models\File;
use Modules\File\app\Repositories\FileRepository;
use Modules\File\app\Services\Uploader\StorageManager;
use Modules\File\app\Services\Uploader\Uploader;

class FileController
{

    public function index() {
        return FileRepository::getAll();
    }

    public function upload(FileRequest $request)
    {
        $file = $request->file('file');
        $isPrivate = $request->boolean('is_private');

        return app(Uploader::class)->uploadFromRequest($file, $isPrivate);
    }

    public function download(File $file){
        return $file->download();
    }

    public function delete(File $file){
         $file->delete();
         return response()->json([
             'message' => 'File successfully deleted'
         ]);
    }
}
