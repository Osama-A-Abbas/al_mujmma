<?php
//use App\Http\Requests\ProductsSystem\ProductSystem\Product\CreateBrandRequest;
namespace App\Http\Requests\ProductsSystem\ProductSystem\ProductImage;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductImageRequest extends FormRequest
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
            'product_item_image' =>  'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',

            //this causes ownership issue so avoid it for now
            //'product_item_id' => 'sometimes|integer|exists:product_items,id',
        ];
    }

    public function messages(): array
    {
        return [
            'product_item_image.image' => 'The uploaded file must be an image.',
            'product_item_image.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif.',
            'product_item_image.max' => 'The image size may not exceed 2MB.',

            // 'product_item_id.exists' => 'The selected product item ID does not exist.',
            // 'product_item_id.integer' => 'The product item ID must be an integer.',

        ];
    }
}
