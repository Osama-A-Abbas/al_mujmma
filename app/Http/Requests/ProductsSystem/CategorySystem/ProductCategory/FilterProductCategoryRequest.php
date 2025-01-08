<?php
//use App\Http\Requests\ProductsSystem\ProductCategory\FilterProductCategoryRequest
namespace App\Http\Requests\ProductsSystem\CategorySystem\ProductCategory;

use Illuminate\Foundation\Http\FormRequest;

class FilterProductCategoryRequest extends FormRequest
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
            'category_name' => 'sometimes|string|max:255',
            'category_description' => 'sometimes|string|max:500',
            'category_image' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
            // 'size_category_id' => 'sometimes|exists:size_categories,id',

            'per_page' => 'sometimes|integer|min:1|max:100', // Pagination

            // ⏬THE ONES with null here are the parent categories⏬
            'parent_category_id' => 'sometimes|nullable|exists:product_categories,id',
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
            'category_name.string' => 'The category name must be a valid string.',
            'category_name.max' => 'The category name may not be greater than 255 characters.',

            'category_description.string' => 'The category description must be a valid string.',
            'category_description.max' => 'The category description may not be greater than 500 characters.',

            'category_image.image' => 'The uploaded file must be an image.',
            'category_image.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif.',
            'category_image.max' => 'The image size may not exceed 2MB.',

            'size_category_id.exists' => 'The selected size category ID does not exist.',

            'parent_category_id.exists' => 'The selected parent category ID does not exist.',

            'per_page.integer' => 'The per page value must be an integer.',
            'per_page.min' => 'The per page value must be at least 1.',
            'per_page.max' => 'The per page value may not exceed 100.',
        ];
    }
}
