<?php

namespace App\Http\Requests\Producto;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductoRequest extends FormRequest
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
            'categoria_id' => 'required|exists:categorias,id',
            'codigo_barras' => 'nullable|string|max:50|unique:productos,codigo_barras',
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'precio_publico' => 'required|numeric|min:1',
            'precio_compra' => 'nullable|numeric|min:1',
            'stock' => 'required|integer|min:1',
            'stock_minimo' =>  'nullable|numeric|min:5',
            'ubicacion' => 'nullable|string|max:100',
            'imagen_path' => 'nullable|url',
        ];
    }
    /**
     * Mensajes de error personalizados para la creación de productos.
     */
    public function messages(): array
    {
        return [
            'categoria_id.required' => 'La categoría es obligatoria.',
            'categoria_id.exists' => 'La categoría seleccionada no existe en el sistema.',
            'codigo_barras.unique' => 'El código de barras ya pertenece a otro producto.',
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'precio_publico.required' => 'El precio publico es obligatorio.',
            'precio_publico.min' => 'El precio publico no puede ser menor o igual a 0.',
            'precio_compra.min' =>  'El precio de compra no puede ser menor o igual a  0',
            'stock.required' => 'El campo stock es obligatorio.',
            'stock.min' => 'El campo stock no puede ser menor o igual a 0',
            'stock_minimo.min' => 'El stock minimo no puede ser menor a 5.',
        ];
    }
}
