<?php

namespace App\Http\Requests\Categoria;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoriaRequest extends FormRequest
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
        $categoriaId = $this->route('categoria');

        return [
            'nombre' => [
                'sometimes', 
                'required', 
                'string', 
                'max:100', 
                Rule::unique('categorias', 'nombre')->ignore($categoriaId)
            ],
            'descripcion' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Mensajes de error personalizados para la categoría.
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre de la categoría es obligatorio.',
            'nombre.unique' => 'Ya existe una categoría con este nombre.',
            'descripcion.max' => 'La descripción no puede exceder los 500 caracteres.',
        ];
    }
}