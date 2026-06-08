<?php

namespace Modules\File\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FileRequest extends FormRequest
{
    public function authorize(){
        return true;
    }

    public function rules(){
        return [
            'file' => 'required|file|mimes:jpeg,jpg,png,mp4,zip,rar,pdf, webp',
            'is_private' => 'boolean',
        ];
    }
}
