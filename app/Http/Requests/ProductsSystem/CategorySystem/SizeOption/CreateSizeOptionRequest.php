<?php
//use namespace App\Http\Requests\ProductsSystem\SizeOption\CreateOptionCategoryRequest;

namespace App\Http\Requests\ProductsSystem\CategorySystem\SizeOption;

use Illuminate\Foundation\Http\FormRequest;

class CreateSizeOptionRequest extends FormRequest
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
            'size_name' => 'required|string|max:255',
            'sort_order' => 'required|integer|min:1|max:99',
            'size_category_id' => 'required|exists:size_categories,id',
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
            'size_name.required' => 'The size name is required.',
            'size_name.string' => 'The size name must be a valid string.',
            'size_name.max' => 'The size name may not be greater than 255 characters.',
            'sort_order.required' => 'The sort order is required.',
            'sort_order.integer' => 'The sort order must be an integer.',
            'sort_order.min' => 'The sort order must be at least 1.',
            'sort_order.max' => 'The sort order may not be greater than 99.',
            'size_category_id.required' => 'The size category ID is required.',
            'size_category_id.exists' => 'The selected size category ID is invalid.',
        ];
    }
}
