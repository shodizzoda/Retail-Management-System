<?php

namespace App\Http\Requests\Suppliers;


use Illuminate\Foundation\Http\FormRequest;

class AdminSupplierUpdateRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'contacts' => ['nullable', 'string', 'max:255'],
        ];
    }
}
