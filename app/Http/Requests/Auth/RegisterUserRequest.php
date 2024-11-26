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
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|digits:10',
            'password' => 'required|string|min:8',
            'user_type_id' => 'required|exists:user_types,id',
            'status_id' => 'nullable|exists:statuses,id',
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
            //e.g of correct date: 2000-01-01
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
                'digits:10',
                'regex:/^[12]\d{9}$/',  // The regular expression ensures that the number starts with 1 or 2, followed by 9 digits
            ],
            'work_prove_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'identification_card_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'market_id' => 'nullable|exists:markets,id',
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
                'regex:/^700\d{7}$/',  // The regex ensures that the number starts with 700, followed by 7 digits
            ],
            'commercial_register_document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'market_logo' => 'required|file|mimes:jpg,jpeg,png|max:1024',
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
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'user_type_id.required' => 'User type is required.',
            'user_type_id.exists' => 'The selected user type is invalid.',
            'date_of_birth.required' => 'Date of birth is required for collectors.',
            'date_of_birth.date' => 'Date of birth must be a valid date.',
            'identification_number.required' => 'Identification number is required.',
            'identification_number.digits' => 'Identification number must be exactly 10 digits.',
            'identification_number.starts_with' => 'Identification number must start with 1 or 2.',
            'market_name.required' => 'Market name is required.',
            'market_branch.required' => 'Market branch is required.',
            'commercial_register_number.required' => 'Commercial register number is required.',
            'commercial_register_number.digits' => 'Commercial register number must be exactly 10 digits.',
            'commercial_register_number.starts_with' => 'Commercial register number must start with 700.',
            'commercial_register_document.required' => 'Commercial register document is required.',
            'commercial_register_document.mimes' => 'Commercial register document must be a PDF, JPG, JPEG, or PNG file.',
            'commercial_register_document.max' => 'Commercial register document size must not exceed 2MB.',
            'market_logo.required' => 'Market logo is required.',
            'market_logo.mimes' => 'Market logo must be a JPG or PNG file.',
            'market_logo.max' => 'Market logo size must not exceed 1MB.',
        ];
    }
}









////////////////////////////
//         Versin        //
/////////////////////////

// namespace App\Http\Requests\AuthRequests\RegisterRequests;

// use Illuminate\Foundation\Http\FormRequest;

// class RegisterUserRequest extends FormRequest
// {
//     /**
//      * Determine if the user is authorized to make this request.
//      */
//     public function authorize(): bool
//     {
//         return true;
//     }

//     /**
//      * Get the validation rules that apply to the request.
//      *
//      * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
//      */
//     public function rules(): array
//     {
//         $rules = [
//             'name' => 'required|string|max:255',
//             'email' => 'required|email|unique:users,email',
//             'phone' => 'required|digits:10',
//             'password' => 'required|string|min:8',
//             'user_type_id' => 'required|exists:user_types,id',
//         ];

//         // Conditional rules based on user_type_id
//         if ($this->input('user_type_id') == 2) {
//             $rules['date_of_birth'] = 'required|integer|min:18';
//             $rules['identification_number'] = 'required|integer|digits:10';
//         } elseif ($this->input('user_type_id') == 3) {
//             $rules['branch'] = 'required|string';
//             $rules['commercial_register'] = 'required|file|mimes:pdf,jpg,jpeg,png|max:2048';
//             $rules['logo'] = 'required|file|mimes:jpg,jpeg,png|max:1024';
//         }

//         return $rules; // This ensures that the rules are returned correctly
//     }
//     public function messages()
//     {
//         return [
//             'name.required' => 'Name is required.',
//             'email.required' => 'Email is required for registration.',
//             'email.email' => 'A valid email address is required.',
//             'email.unique' => 'This email is already registered.',
//             'phone.required' => 'Phone number is required.',
//             'phone.digits' => 'Phone number must be exactly 10 digits.',
//             'password.required' => 'Password is required.',
//             'password.min' => 'Password must be at least 8 characters.',
//             'user_type_id.required' => 'User type is required.',
//             'user_type_id.exists' => 'The selected user type is invalid.',
//             'age.required' => 'Age is required for collectors.',
//             'age.min' => 'Age must be more than 18.',
//             'branch.required' => 'Branch is required for market users.',
//             'commercial_register.required' => 'Commercial register is required for market users.',
//             'commercial_register.file' => 'Commercial register must be a file.',
//             'commercial_register.mimes' => 'Commercial register must be a PDF, JPG, JPEG, or PNG file.',
//             'commercial_register.max' => 'Commercial register file size must not exceed 2MB.',
//             'logo.required' => 'Logo is required for market users.',
//             'logo.file' => 'Logo must be a file.',
//             'logo.mimes' => 'Logo must be a JPG or PNG file.',
//             'logo.max' => 'Logo file size must not exceed 1MB.',

//         ];
//     }
// }
