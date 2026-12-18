<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name'        => ['required', 'string', 'min:3', 'max:112',
                              Rule::unique('products')->where('category_id', $this->input('category_id'))
                                  ->ignore($productId)],
            'description' => ['nullable', 'string', 'max:2000'],
            'sku'         => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9]{2,6}-[A-Z0-9]{2,13}$/',
                              Rule::unique('products')->ignore($productId)],
            'price'       => ['required', 'numeric', 'min:0', 'max:9999999'],
            'stock'       => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active'   => ['boolean'],
            'tags'        => ['array'],
            'tags.*'      => ['integer', 'exists:tags,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'        => 'Поле «:attribute» обязательно.',
            'integer'         => 'Поле «:attribute» должно быть целым числом.',
            'numeric'         => 'Поле «:attribute» должно быть числом.',
            'string'          => 'Поле «:attribute» должно быть строкой.',
            'boolean'         => 'Поле «:attribute» должно быть да или нет.',
            'name.min'        => 'Название не короче :min символов.',
            'name.max'        => 'Название не длиннее :max символов.',
            'description.max' => 'Описание не длиннее :max символов.',
            'sku.max'         => 'Артикул не длиннее :max символов.',
            'price.min'       => 'Цена не может быть меньше :min.',
            'price.max'       => 'Цена не может быть больше :max.',
            'stock.min'       => 'Остаток не может быть меньше :min.',
            'stock.max'       => 'Остаток не может быть больше :max.',
            'name.unique'     => 'В этой категории уже есть товар с таким названием.',
            'sku.unique'      => 'Товар с таким артикулом уже существует.',
            'sku.regex'       => 'Артикул: заглавные латинские буквы и цифры, через дефис (например, XM-RVC10).',
            'category_id.exists' => 'Выбранная категория не существует.',
            'tags.*.exists'   => 'Выбранная метка не существует.',
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'Категория',
            'name'        => 'Название',
            'description' => 'Описание',
            'sku'         => 'Артикул',
            'price'       => 'Цена',
            'stock'       => 'Остаток',
            'is_active'   => 'В продаже',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }
}
