<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveMotorcycleRequest extends FormRequest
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
            'manufacturer_id' => 'required|exists:manufacturers,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'description' => 'required|string|max:5000',
            'model_year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'price' => 'required|numeric|min:0|max:99999999.99',
            'engine_cc' => 'required|integer|min:1|max:10000',
            'power_kw' => 'required|numeric|min:0.01|max:999.99',
            'weight_kg' => 'required|numeric|min:1|max:999.99',
            'stock_quantity' => 'required|integer|min:0|max:10000',
            'is_featured' => 'required|boolean',
            'is_active' => 'required|boolean',
        ];
    }
}
