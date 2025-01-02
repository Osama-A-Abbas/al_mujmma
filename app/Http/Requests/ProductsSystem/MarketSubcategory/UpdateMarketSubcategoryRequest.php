<?php
//use App\Http\Requests\ProductsSystem\MarketSubcategory\UpdateMarketSubcategoryRequest;
namespace App\Http\Requests\ProductsSystem\MarketSubcategory;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMarketSubcategoryRequest extends FormRequest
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
            //'market_id' => 'required|exists:markets,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|max:500',
            'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
            'market_category_id' => 'sometimes|exists:market_categories,id',
            'is_active' => 'sometimes|in:0,1',
        ];
    }

       /**
     * Get custom messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'market_id.exists' => 'The selected market ID does not exist.',
            'market_category_id.exists' => 'The selected market category ID does not exist.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'description.string' => 'The description must be a string.',
            'description.max' => 'The description may not be greater than 500 characters.',
            'image.image' => 'The image must be a valid image file.',
            'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif.',
            'image.max' => 'The image size may not be greater than 2048 kilobytes.',
            'is_active.in' => 'The is_active field must be either 0 or 1.',
        ];
    }
}
