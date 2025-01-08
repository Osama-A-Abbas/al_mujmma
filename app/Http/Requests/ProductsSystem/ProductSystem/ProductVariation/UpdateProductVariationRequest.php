<?php
//use App\Http\Requests\ProductsSystem\ProductSystem\Product\CreateBrandRequest;
namespace App\Http\Requests\ProductsSystem\ProductSystem\ProductVariation;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductVariationRequest extends FormRequest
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

            'product_category_id' => 'sometimes|integer|exists:product_categories,id',
            // 'market_category_id' => 'sometimes|exists:market_categories,id',
            // 'market_subcategory_id' => 'sometimes|nullable|exists:market_subcategories,id',
            'brand_id' => 'sometimes|exists:brands,id',
        ];
    }

    public function messages(): array
    {
        return [
            // Product Name
            'product_name.required' => 'The product name field is required.',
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

            // global Category ID
            'product_category_id.exists' => 'The selected market category does not exist.',

            // Market Subcategory ID
            //'market_subcategory_id.exists' => 'The selected market subcategory does not exist.',

            // Brand ID
            'brand_id.exists' => 'The selected brand does not exist.',
        ];
    }
}
