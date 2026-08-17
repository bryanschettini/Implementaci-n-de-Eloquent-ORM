<?php

namespace App\Http\Requests;

use App\Models\MenuItem;
use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class StoreMenuItemRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado a realizar esta petición.
     * No se maneja autenticación en este alcance del proyecto, por lo que
     * se permite libremente; queda listo para integrarse con Sanctum/JWT.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para la creación de un elemento del menú.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'category' => ['required', 'string', Rule::in(MenuItem::CATEGORIES)],
            'is_available' => ['sometimes', 'boolean'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'branch_id' => ['nullable', 'integer', 'min:1'],
        ];
    }

    /**
     * Mensajes de validación personalizados en español.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del platillo es obligatorio.',
            'price.required' => 'El precio es obligatorio.',
            'price.numeric' => 'El precio debe ser un valor numérico.',
            'price.min' => 'El precio no puede ser negativo.',
            'category.required' => 'La categoría es obligatoria.',
            'category.in' => 'La categoría debe ser una de: '.implode(', ', MenuItem::CATEGORIES).'.',
            'image_url.url' => 'La URL de la imagen no tiene un formato válido.',
        ];
    }

    /**
     * Estandariza la respuesta de error de validación como JSON (API-first).
     */
    protected function failedValidation(ValidatorContract $validator): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Los datos proporcionados no son válidos.',
            'errors' => $validator->errors(),
        ], 422));
    }
}
