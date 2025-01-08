<?php
//use App\Http\Requests\ProductsSystem\ProductSystem\Product\CreateBrandRequest;
namespace App\Http\Requests\ProductsSystem\ProductSystem\ProductItem;

use Illuminate\Foundation\Http\FormRequest;

class FilterProductItemRequest extends FormRequest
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
            'original_price' => 'sometimes|numeric|min:0|max:1000000',
            'sale_price' => 'sometimes|nullable|numeric|min:0|max:1000000',
            'stock_quantity' => 'sometimes|nullable|integer|min:0|max:1000000',
            'barcode_image' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

            'market_id' => 'sometimes|integer|exists:markets,id',
            'product_id' => 'sometimes|integer|exists:products,id',
            'per_page' => 'sometimes|integer|min:1|max:100', // Pagination
        ];
    }

    /**
     * Custom messages for validation rules.
     */
    public function messages(): array
    {
        return [
            // Original Price
            //'original_price.required' => 'The original price is required.',
            'original_price.numeric' => 'The original price must be a valid number.',
            'original_price.min' => 'The original price must be at least 0.',
            'original_price.max' => 'The original price may not exceed 1,000,000.',

            // Sale Price
            'sale_price.numeric' => 'The sale price must be a valid number.',
            'sale_price.min' => 'The sale price must be at least 0.',
            'sale_price.max' => 'The sale price may not exceed 1,000,000.',

            // Stock Quantity
            'stock_quantity.integer' => 'The stock quantity must be a valid integer.',
            'stock_quantity.min' => 'The stock quantity must be at least 0.',
            'stock_quantity.max' => 'The stock quantity may not exceed 1,000,000.',

            // Barcode Image
            //'barcode_image.required' => 'The barcode image is required.',
            'barcode_image.image' => 'The barcode image must be a valid image file.',
            'barcode_image.mimes' => 'The barcode image must be in one of the following formats: jpeg, png, jpg, gif.',
            'barcode_image.max' => 'The barcode image size may not exceed 2MB.',

            // Market ID
           // 'market_id.required' => 'The market ID is required.',
            'market_id.integer' => 'The market ID must be a valid integer.',
            'market_id.exists' => 'The selected market does not exist.',

            // Product ID
            'product_id.integer' => 'The product ID must be a valid integer.',
            'product_id.exists' => 'The selected product does not exist.',
        ];
    }
}

