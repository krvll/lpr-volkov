<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\ProductRequest;
use Illuminate\Validation\Rule;

class ProductApiRequest extends ProductRequest
{
    public function rules(): array
    {
        $product    = $this->route('product');
        $required   = $this->isMethod('PATCH') ? 'sometimes' : 'required';
        $categoryId = $this->input('category_id', $product?->category_id);

        return [
            'category_id' => [$required, 'integer', 'exists:categories,id'],
            'name'        => [$required, 'string', 'min:3', 'max:112',
                              Rule::unique('products')->where('category_id', $categoryId)->ignore($product?->id)],
            'description' => ['nullable', 'string', 'max:2000'],
            'sku'         => [$required, 'string', 'max:20', 'regex:/^[A-Z0-9]{2,6}-[A-Z0-9]{2,13}$/',
                              Rule::unique('products')->ignore($product?->id)],
            'price'       => [$required, 'numeric', 'min:0', 'max:9999999'],
            'stock'       => [$required, 'integer', 'min:0', 'max:100000'],
            'is_active'   => ['sometimes', 'boolean'],
            'tags'        => ['sometimes', 'array'],
            'tags.*'      => ['integer', 'exists:tags,id'],
        ];
    }

    protected function prepareForValidation(): void
    {
    }
}
