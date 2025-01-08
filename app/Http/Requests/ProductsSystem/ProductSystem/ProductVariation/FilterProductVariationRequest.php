<?php
//use App\Http\Requests\ProductsSystem\ProductSystem\Product\CreateBrandRequest;
namespace App\Http\Requests\ProductsSystem\ProductSystem\ProductVariation;

use Illuminate\Foundation\Http\FormRequest;

class FilterProductVariationRequest extends FormRequest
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
            'product_name' => 'sometimes|string|max:255',
            'product_description' => 'sometimes|string|max:500',
            'care_instructions' => 'sometimes|string|max:500',
            'about' => 'sometimes|string|max:500',

            'brand_id' => 'sometimes|integer|exists:brands,id',
            'product_category_id' => 'sometimes|integer|exists:product_categories,id',

            'per_page' => 'sometimes|integer|min:1|max:100', // Pagination
        ];
    }

    public function messages(): array
    {
        return [
            // Product Name
            'product_name.max' => 'The product name may not be greater than 255 characters.',
            'product_name.string' => 'The product name must be a valid string.',

            // Product Description
            'product_description.max' => 'The product description may not be greater than 500 characters.',
            'product_description.string' => 'The product description must be valid string.',

            // Care Instructions
            'care_instructions.max' => 'The care instructions may not be greater than 500 characters.',
            'care_instructions.string' => 'The care instructions must be valid string.',

            // About
            'about.max' => 'The about field may not be greater than 500 characters.',
            'about.string' => 'The about field must be valid string.',

            // Product Category ID
            'product_category_id.exists' => 'The selected market category does not exist.',

            // Brand ID
            'brand_id.exists' => 'The selected brand does not exist.',

            'per_page.integer' => 'The per page value must be an integer.',
            'per_page.min' => 'The per page value must be at least 1.',
            'per_page.max' => 'The per page value may not exceed 100.',

        ];
    }
}
