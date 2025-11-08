<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'min:3'],
            'sale_price' => ['sometimes', 'required', 'numeric', 'min:0.01'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Informe um nome para o produto.',
            'name.min' => 'O nome do produto deve ter pelo menos 3 caracteres.',
            'sale_price.required' => 'Informe o preço de venda sugerido.',
            'sale_price.numeric' => 'O preço de venda deve ser numérico.',
            'sale_price.min' => 'O preço de venda deve ser maior que zero.',
        ];
    }
}
