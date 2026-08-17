<?php

namespace App\Http\Requests;

use App\Models\MenuItem;
use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateMenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para actualizar un elemento del menú.
     * Se usa 'sometimes' para soportar tanto PUT (reemplazo completo)
     * como PATCH (actualización parcial) con el mismo Form Request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0', 'max:99999.99'],
            'category' => ['sometimes', 'required', 'string', Rule::in(MenuItem::CATEGORIES)],
            'is_available' => ['sometimes', 'boolean'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'branch_id' => ['nullable', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del platillo no puede quedar vacío.',
            'price.numeric' => 'El precio debe ser un valor numérico.',
            'price.min' => 'El precio no puede ser negativo.',
            'category.in' => 'La categoría debe ser una de: '.implode(', ', MenuItem::CATEGORIES).'.',
            'image_url.url' => 'La URL de la imagen no tiene un formato válido.',
        ];
    }

    protected function failedValidation(ValidatorContract $validator): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Los datos proporcionados no son válidos.',
            'errors' => $validator->errors(),
        ], 422));
    }
}
