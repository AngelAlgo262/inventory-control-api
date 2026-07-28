<?php

namespace App\Http\Requests\Producto;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductoRequest extends FormRequest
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
        // Obtener el ID del producto desde el parámetro de la ruta ({producto})
        $productoId = $this->route('producto');

        return [
            'categoria_id' => ['sometimes', 'required', 'exists:categorias,id'],
            'codigo_barras' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('productos', 'codigo_barras')->ignore($productoId)
            ],
            'nombre' => ['sometimes', 'required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string'],
            'precio_publico' => ['sometimes', 'required', 'numeric', 'min:1'],
            'precio_compra' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0'],
            'ubicacion' => ['nullable', 'string', 'max:100'],
            'imagen_path' => ['nullable', 'string', 'max:255'],
            'activo' => ['nullable', 'boolean'],
            'stock_minimo' => ['sometimes', 'required', 'integer', 'min:5'],
        ];
    }

    /**
     * Mensajes de error personalizados.
     */
    public function messages(): array
    {
        return [
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'codigo_barras.unique' => 'El código de barras ya pertenece a otro producto.',
            'precio_publico.min' => 'El precio publico no puede ser menor o igual a 0.',
            'stock_minimo.min' => 'El stock no puede ser menor a 5.',
        ];
    }
}