<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0.01'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.required' => 'Selecione o cliente.',
            'customer_id.exists' => 'Cliente informado não foi encontrado.',
            'items.required' => 'Informe pelo menos um produto.',
            'items.array' => 'Os produtos devem ser enviados como lista.',
            'items.min' => 'Informe pelo menos um produto.',
            'items.*.product_id.required' => 'Informe o produto.',
            'items.*.product_id.exists' => 'Produto informado não foi encontrado.',
            'items.*.quantity.required' => 'Informe a quantidade.',
            'items.*.quantity.min' => 'A quantidade deve ser maior que zero.',
            'items.*.unit_price.required' => 'Informe o preço unitário.',
            'items.*.unit_price.min' => 'O preço unitário deve ser maior que zero.',
        ];
    }
}
