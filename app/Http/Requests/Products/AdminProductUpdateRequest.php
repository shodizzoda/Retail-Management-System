<?php

namespace App\Http\Requests\Products;


use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminProductUpdateRequest extends FormRequest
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
        /** @var \App\Models\Product $product */
        $product = $this->route('product');

        return [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(function ($query) use ($product) {
                    $query->where('is_active', true);

                    if ($product) {
                        $query->orWhere('id', $product->category_id);
                    }
                }),
            ],
            'name' => ['required', 'string', 'max:255'],
            'min_stock_quantity' => ['required', 'numeric', 'min:0', 'decimal:0,3'],
            'sale_price' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'unit' => ['required', Rule::in(['pcs', 'kg', 'l'])],
            'barcode' => ['nullable', 'string', 'max:50', Rule::unique('products', 'barcode')->ignore($this->route('product'))],

        ];
    }
}
