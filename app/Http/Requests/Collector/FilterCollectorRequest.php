<?php
namespace App\Http\Requests\Collector;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class FilterCollectorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = auth()->user();
        return in_array($user->user_type_id, [3, 4]); // Markets and Admins
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Filtering Fields
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255',
            'phone' => ['sometimes', 'string', 'regex:/^[1-9]\d{11}$/'],
            'status_id' => 'sometimes|integer|exists:statuses,id',
            'view_mode' => 'sometimes|string|in:own,search', // New field
            'market_id' => 'sometimes|integer|exists:markets,id',
            // Pagination
            'per_page' => 'sometimes|integer|min:1|max:100',
        ];
    }

    /**
     * Add custom validation logic.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $user = auth()->user();
            if ($user->isMarket() && !$this->has('view_mode')) {
                $validator->errors()->add('view_mode', 'The view_mode field is required for market users.');
            }
        });
    }

    /**
     * Custom error messages for validation.
     */
    public function messages(): array
    {
        return [
            'email.email' => 'A valid email address is required.',
            'email.unique' => 'This email is already registered.',
            'phone.regex' => 'Phone number must be in international format (e.g., 9661234567).',
            'view_mode.required' => 'The view_mode field is required for market users.',
            'view_mode.in' => 'The view_mode must be either "own" or "search".',
        ];
    }
}
