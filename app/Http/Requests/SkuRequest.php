<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SkuRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'code' => 'required|min:3|max:255|unique:skus,code',
            'name' => 'required|min:3|max:255',
        ];

        if($this->route()->named('skus.update')){
            $rules['code'] .= ',' . $this->route()->parameter('sku')->id;
        }

        return $rules;
    }
}
