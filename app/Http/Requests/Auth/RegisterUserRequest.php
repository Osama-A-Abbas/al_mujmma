<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class RegisterUserRequest extends FormRequest
{
    // Determine if the user is authorized to make this request.
    public function authorize(): bool
    {
        return true;
    }



    /*
 * Get the validation rules that apply to the registration request.
 * The rules vary based on the user type:
 * - Base rules are always applied.
 * - Additional rules are merged for collectors (user_type_id = 2).
 * - Additional rules are merged for markets (user_type_id = 3).
*/
    public function rules(): array
    {
        $rules = $this->baseRules();

        switch ($this->input('user_type_id')) {
            case 2:
                $rules = array_merge($rules, $this->collectorRules());
                break;
            case 3:
                $rules = array_merge($rules, $this->marketRules());
                break;
        }

        return $rules;
    }


    /*
     * Returns the base set of rules that are always applied.
     * These rules are merged with the appropriate set of rules
     * based on the value of `user_type_id`.
    */
    private function baseRules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|max:255',
            'phone' => 'required|string|regex:/^[1-9]\d{11}$/',
            'password' => [
                'required',
                'string',
                'min:8',
                'max:24',
                'regex:/[A-Z]/',       // Uppercase
                'regex:/[a-z]/',       // Lowercase
                'regex:/[0-9]/',       // Number
                'regex:/[@$!%*?&#]/',  // Special char
            ],
            'user_type_id' => 'required|exists:user_types,id|digits:1',
            'status_id' => 'nullable|in:1,2,3',
            // 'wallet_id' =>'nullable',
        ];
    }



    /*
     * Returns the set of rules for a collector.
     * The rules include:
     * - date_of_birth: The user must be at least 18 years old.
     * - identification_number: A 10-digit number starting with 1 or 2.
     * - work_prove_document: A file that must be a PDF, JPG, JPEG, or PNG image.
     * - market_id: The id of a valid market.
     */
    private function collectorRules(): array
    {
        return [
            // Required for all collector type users
            'date_of_birth' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $parsed = Carbon::parse($value);
                    if (!$parsed || $parsed->age < 18) {
                        $fail('The user must be at least 18 years old.');
                    }
                },
            ],
            'identification_number' => [
                'required',
                'unique:collectors,identification_number',
                'digits:10',
                'regex:/^[12]\d{9}$/',  // Ensures it starts with 1 or 2 followed by 9 digits
            ],
            'identification_card_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',

            // Optional but must come together
            'work_prove_document' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:2048',
                function ($attribute, $value, $fail) {
                    if (request()->hasFile('work_prove_document') && !request()->input('market_id')) {
                        $fail('The market_id field is required when work_prove_document is provided.');
                    }
                },
            ],
            'market_id' => [
                'nullable',
                'exists:markets,id',
                function ($attribute, $value, $fail) {
                    if ($value && !request()->hasFile('work_prove_document')) {
                        $fail('The work_prove_document field is required when market_id is provided.');
                    }
                },
            ],
        ];
    }




    /*
     * Returns the set of rules for a market.
     * The rules include:
     * - market_name: Must be a required string with a maximum length of 255 characters.
     * - market_branch: Must be a required string with a maximum length of 255 characters.
     * - commercial_register_number: Must be a required 10-digit number starting with '700'.
     * - commercial_register_document: Must be a required file of type PDF, JPG, JPEG, or PNG with a maximum size of 2048 KB.
     * - market_logo: Must be a required file of type JPG, JPEG, or PNG with a maximum size of 1024 KB.
     */
    private function marketRules(): array
    {
        return [
            'market_name' => 'required|string|max:255',
            'market_branch' => 'required|string|max:255',
            'commercial_register_number' => [
                'required',
                'digits:10',
                'unique:markets,commercial_register_number',
                'regex:/^700\d{7}$/',  // The regex ensures that the number starts with 700, followed by 7 digits
            ],
            'commercial_register_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'market_logo' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'number_of_collectors' => 'nullable|integer|min:0|max:500',
        ];
    }


    /**
     * Returns an array of error messages for the fields in the request.
     * The key is the field name and the value is the error message.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required for registration.',
            'email.email' => 'A valid email address is required.',
            'email.unique' => 'This email is already registered.',

            'phone.required' => 'Phone number is required.',
            'phone.digits' => 'Phone number must be exactly 10 digits.',
            'phone.regex' => 'Phone number must be in international format (e.g., 9661234567).',
            'password.regex' => 'Password must include at least one uppercase letter, one number, and one special character.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.max' => 'Password must not exceed 24 characters.',

            'status_id.in' => 'Invalid User status.',

            'user_type_id.required' => 'User type is required.',
            'user_type_id.exists' => 'The selected user type is invalid.',

            'date_of_birth.required' => 'Date of birth is required for collectors.',
            'date_of_birth.date' => 'Date of birth must be a valid date.',

            'identification_number.required' => 'Identification number is required.',
            'identification_number.digits' => 'Identification number must be exactly 10 digits.',
            'identification_number.starts_with' => 'Identification number must start with 1 or 2.',
            'identification_number.unique' => 'Identification number must be unique.',
            'identification_number.required' => 'Identification number must start with 1 or 2.',
            'market_name.required' => 'Market name is required.',
            'market_branch.required' => 'Market branch is required.',

            'commercial_register_number.required' => 'Commercial register number is required.',
            'commercial_register_number.digits' => 'Commercial register number must be exactly 10 digits.',
            'commercial_register_number.starts_with' => 'Commercial register number must start with 700.',
            'commercial_register_number.regex' => 'Commercial register number must start with 700 and be exactly 10 digits.',
            'commercial_register_number.unique' => 'Commercial register number must be unique.',
            'commercial_register_document.required' => 'Commercial register document is required.',
            'commercial_register_document.mimes' => 'Commercial register document must be a PDF, JPG, JPEG, or PNG file.',
            'commercial_register_document.max' => 'Commercial register document size must not exceed 2MB.',

            'market_logo.required' => 'Market logo is required.',
            'market_logo.mimes' => 'Market logo must be a JPG or PNG file.',
            'market_logo.max' => 'Market logo size must not exceed 1MB.',
        ];
    }
}
