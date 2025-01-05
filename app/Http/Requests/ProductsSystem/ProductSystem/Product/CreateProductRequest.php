<?php
//use App\Http\Requests\ProductsSystem\ProductSystem\Product\CreateBrandRequest;

namespace App\Http\Requests\ProductsSystem\ProductSystem\Product;

use Illuminate\Foundation\Http\FormRequest;

class CreateProductRequest extends FormRequest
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
            'brand_name' => 'required|string|max:255',
            'brand_description' => 'sometimes|string|max:500',
            'brand_logo' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'brand_name.required' => 'The market ID field is required.',
            'brand_name.max' => 'Maximum Name characters is 255',
            'brand_name.string' => 'The brand_name must be a string.',

            'brand_description.max' => 'Maximum Description characters is 500',
            'brand_description.string' => 'The brand_description must be a string.',

            //'brand_logo.required' => 'The image field is required.',
            'brand_logo.image' => 'The image must be a valid image file.',
            'brand_logo.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif.',
            'brand_logo.max' => 'The image size may not be greater than 2048 kilobytes.',
        ];
    }
}
