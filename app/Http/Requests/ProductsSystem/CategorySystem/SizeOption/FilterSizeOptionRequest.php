<?php
//use namespace App\Http\Requests\ProductsSystem\SizeOption\FilterSizeOptionRequest;

namespace App\Http\Requests\ProductsSystem\CategorySystem\SizeOption;

use Illuminate\Foundation\Http\FormRequest;

class FilterSizeOptionRequest extends FormRequest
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
            'size_name' => 'sometimes|string|max:255',
            'sort_order' => 'sometimes|integer|min:1|max:99',
            'size_category_id' => 'sometimes|nullable|exists:size_categories,id',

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
            'size_name.string' => 'The size name must be a valid string.',
            'size_name.max' => 'The size name may not be greater than 255 characters.',
            'sort_order.integer' => 'The sort order must be an integer.',
            'sort_order.min' => 'The sort order must be at least 1.',
            'sort_order.max' => 'The sort order may not be greater than 99.',
            'size_category_id.exists' => 'The selected size category ID is invalid.',
            'per_page.integer' => 'The per page value must be an integer.',
            'per_page.min' => 'The per page value must be at least 1.',
            'per_page.max' => 'The per page value may not exceed 100.',
        ];
    }
}
