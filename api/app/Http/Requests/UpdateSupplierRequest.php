<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $supplierId = $this->route('supplier');

        return [
            'name' => ['sometimes', 'required', 'string', 'min:3'],
            'document' => [
                'sometimes',
                'nullable',
                'string',
                'min:5',
                'max:32',
                'unique:suppliers,document,'.$supplierId,
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Informe o nome do fornecedor.',
            'name.min' => 'O nome do fornecedor deve ter pelo menos 3 caracteres.',
            'document.unique' => 'Já existe um fornecedor com este documento.',
        ];
    }
}
