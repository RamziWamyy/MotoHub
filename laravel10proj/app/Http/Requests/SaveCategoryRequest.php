<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCategoryRequest extends FormRequest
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
        $uniqueName = Rule::unique('categories', 'name');

        if ($this->route('category')) 
        {
            $uniqueName->ignore(
                $this->route('category')
            );
        }

        return [
            'name' => [
                'required',
                'string',
                'max:150',
                $uniqueName
            ],

            'description' => 'nullable|string|max:5000',
        ];
    }
}
