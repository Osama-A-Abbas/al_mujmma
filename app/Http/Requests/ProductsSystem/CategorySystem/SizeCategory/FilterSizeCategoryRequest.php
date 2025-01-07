<?php
//use namespace App\Http\Requests\ProductsSystem\SizeCategory\FilterSizeCategoryRequest;

namespace App\Http\Requests\ProductsSystem\CategorySystem\SizeCategory;

use Illuminate\Foundation\Http\FormRequest;

class FilterSizeCategoryRequest extends FormRequest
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
            'size_category_name' => 'sometimes|string|max:255',

            'per_page' => 'sometimes|integer|min:1|max:100', // Pagination

        ];
    }


    /**
     * Get the custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'size_category_name.required' => 'The category name is required.',
            'size_category_name.string' => 'The category name must be a valid string.',
            'size_category_name.max' => 'The category name may not be greater than 255 characters.',


            'per_page.integer' => 'The per page value must be an integer.',
            'per_page.min' => 'The per page value must be at least 1.',
            'per_page.max' => 'The per page value may not exceed 100.',
        ];
    }
}
