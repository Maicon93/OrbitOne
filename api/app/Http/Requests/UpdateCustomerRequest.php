<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $customerId = $this->route('customer');

        return [
            'name' => ['sometimes', 'required', 'string', 'min:3'],
            'document' => ['sometimes', 'required', 'string', 'min:5', 'max:32', 'unique:customers,document,'.$customerId],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Informe o nome do cliente.',
            'name.min' => 'O nome do cliente deve ter pelo menos 3 caracteres.',
            'document.required' => 'Informe o documento do cliente.',
            'document.unique' => 'Já existe um cliente com este documento.',
        ];
    }
}
