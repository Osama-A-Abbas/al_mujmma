<?php
//use App\Http\Requests\ProductsSystem\ProductSystem\Product\CreateBrandRequest;
namespace App\Http\Requests\ProductsSystem\ProductSystem\ProductSizeVariation;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductSizeVariationRequest extends FormRequest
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
            'product_item_id' => 'sometimes|integer|exists:product_items,id',

            'size_option_id' => 'sometimes|exists:size_options,id',

            'quantity' => 'sometimes|integer|max:1000000',

        ];
    }

    public function messages(): array
    {
        return [
            // Product Item ID
            'product_item_id.required' => 'The product item ID field is required.',
            'product_item_id.integer' => 'The product item ID must be a valid integer.',
            'product_item_id.exists' => 'The selected product item does not exist.',

            // Size Option ID
            'size_option_id.required' => 'The size option ID field is required.',
            'size_option_id.exists' => 'The selected size option does not exist.',

            // Quantity
            'quantity.integer' => 'The quantity must be a valid integer.',
            'quantity.max' => 'The quantity may not be greater than 500.',

        ];
    }
}
