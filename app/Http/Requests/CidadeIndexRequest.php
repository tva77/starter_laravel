<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CidadeIndexRequest extends FormRequest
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
            'search' => 'nullable|string|max:255',
            'uf_id' => 'nullable|integer|exists:ufs,id',
            'per_page' => 'nullable|integer|min:1|max:100',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'search.string' => 'O campo busca deve ser uma string.',
            'search.max' => 'O campo busca não pode ter mais que 255 caracteres.',
            'uf_id.integer' => 'O campo UF deve ser um número inteiro.',
            'uf_id.exists' => 'A UF selecionada não existe.',
            'per_page.integer' => 'O campo itens por página deve ser um número inteiro.',
            'per_page.min' => 'O número mínimo de itens por página é 1.',
            'per_page.max' => 'O número máximo de itens por página é 100.',
        ];
    }
}
