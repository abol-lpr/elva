<?php

namespace Modules\Product\app\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

class ProductRequest extends FormRequest
{
    public function authorize(){
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'size_description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'wholesale_price' => ['nullable', 'numeric', 'min:0', 'lte:price'],
            'age_group' => ['required', 'string', 'max:255'],
            'ester_genus' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'نام محصول الزامی است.',
            'price.required' => 'قیمت محصول الزامی است.',
            'price.numeric' => 'قیمت باید عددی باشد.',
            'wholesale_price.numeric' => 'قیمت عمده باید عددی باشد.',
            'wholesale_price.lte' => 'قیمت عمده نمی‌تواند از قیمت اصلی بیشتر باشد.',
            'category_id.exists' => 'دسته‌بندی انتخاب شده معتبر نیست.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'message' => 'The given data was invalid.',
            'errors' => $validator->errors(),
        ], 422));
    }
}
