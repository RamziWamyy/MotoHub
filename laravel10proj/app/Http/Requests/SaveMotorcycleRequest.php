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
        $rules = [
            'manufacturer_id' => 'required|exists:manufacturers,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'description' => 'required|string|max:5000',
            'model_year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'price' => 'required|numeric|decimal:0,2|min:0|max:99999999.99',
            'power_kw' => 'required|numeric|decimal:0,2|min:0.01|max:999.99',
            'weight_kg' => 'required|numeric|decimal:0,2|min:1|max:999.99',
            'weight_kg' => 'required|numeric|min:1|max:999.99',
            'stock_quantity' => 'required|integer|min:0|max:10000',
            'is_featured' => 'required|boolean',
            'is_active' => 'required|boolean',
            'licence_category_ids' => 'nullable|array',
            'licence_category_ids.*' => 'integer|distinct|exists:licence_categories,id',
        ];

        if ($this->routeIs('management.motorcycles.store')) 
        {
            $rules['image'] = 'nullable|required_with:alt_text|image|mimes:jpg,jpeg,png,webp|max:2048';

            $rules['alt_text'] = 'nullable|required_with:image|string|max:150';
        }

        return $rules;
    }
}
