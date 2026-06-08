<?php

namespace Modules\File\app\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\File\app\Services\Uploader\StorageManager;

class File extends Model
{
    protected $fillable = [
        'name',
        'type',
        'size',
        'is_private',
    ];

    public function download()
    {
        return resolve(StorageManager::class)->downloadFile($this->is_private , $this->name , $this->type);
    }

    public function delete(){
        resolve(StorageManager::class)->deleteFile($this->is_private , $this->name , $this->type);
        parent::delete();
    }
}
