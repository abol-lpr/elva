<?php

namespace Modules\Product\app\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class VariantRequest extends FormRequest
{
    public function authorize(){
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'color_name' => ['required', 'string', 'max:255',],
            'color_code' => ['required', 'string', 'max:255',],
            'stock' => ['nullable', 'integer', 'min:0',],
            ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'product_id.required' => 'شناسه محصول الزامی است.',
            'product_id.integer' => 'شناسه محصول باید عددی باشد.',
            'product_id.exists' => 'محصول انتخاب شده معتبر نیست.',

            'color_name.required' => 'نام رنگ الزامی است.',
            'color_name.string' => 'نام رنگ باید متن باشد.',
            'color_name.max' => 'نام رنگ نباید بیشتر از 255 کاراکتر باشد.',

            'color_code.required' => 'کد رنگ الزامی است.',
            'color_code.string' => 'کد رنگ باید متن باشد.',
            'color_code.max' => 'کد رنگ نباید بیشتر از 255 کاراکتر باشد.',

            'stock.integer' => 'موجودی باید عددی باشد.',
            'stock.min' => 'موجودی نمی‌تواند منفی باشد.',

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
