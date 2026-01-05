<?php

namespace App\Http\Requests;

use App\Models\Produto;
use Illuminate\Foundation\Http\FormRequest;
use SebastianBergmann\Type\Parameter;

class UpdateProdutoRequest extends FormRequest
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
        return [
             'name' => [
            'required',
            'string',
            'max:255' // Garante que o nome é único na tabela 'produtos'
        ],
        'description' => [
            'nullable',
            'string'
        ],
        // O preço deve ser numérico (aceita ponto ou vírgula dependendo da config), maior ou igual a zero.
        // O regex é opcional, mas ajuda a garantir o formato de moeda, se necessário.
        'price' => [
            'required',
            'numeric',
            'min:0'

        ],
        'stock' => [
            'required',
            'integer',
            'min:0'
        ],
        // Garante que a categoria é uma string e está entre os valores definidos na sua migração (ENUM).
        'category' => [
            'required',
            'string',
            'in:eletronicos,roupas,alimentos,moveis,outros'
        ]
        ];
    }
}
