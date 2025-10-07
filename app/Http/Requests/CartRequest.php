<?php

namespace App\Http\Requests;

use App\DTOs\CartDTO;
use Illuminate\Foundation\Http\FormRequest;

class CartRequest extends FormRequest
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
            'name' => 'required|min:3|max:255',
            'phone' => 'required|string',
            'email' => 'nullable|string|email',
            'address' => 'nullable|string',
            'comment' => 'nullable|string',
        ];

        return $rules;
    }

    public function toDTO(): CartDTO
    {
        return CartDTO::fromArray($this->validated());
    }
}
