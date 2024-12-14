<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class CollectorUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /*
 * Returns the set of rules for a collector.
 * The rules include:
 * - date_of_birth: The user must be at least 18 years old.
 * - identification_number: A 10-digit number starting with 1 or 2.
 * - work_prove_document: A file that must be a PDF, JPG, JPEG, or PNG image.
 * - market_id: The id of a valid market.
 */

    public function rules(): array
    {
        return [
            // Required for all collector type users
            'date_of_birth' => [
                'sometimes|nullable',
                'date',
                function ($attribute, $value, $fail) {
                    $parsed = Carbon::parse($value);
                    if (!$parsed || $parsed->age < 18) {
                        $fail('The user must be at least 18 years old.');
                    }
                },
            ],
            'identification_number' => [
                'sometimes|nullable',
                'unique:collectors,identification_number',
                'digits:10',
                'regex:/^[12]\d{9}$/',  // Ensures it starts with 1 or 2 followed by 9 digits
            ],
            'identification_card_document' => 'sometimes|nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',

            // Optional but must come together
            'work_prove_document' => [
                'sometimes|nullable',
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
                'sometimes|nullable',
                'exists:markets,id',
                function ($attribute, $value, $fail) {
                    if ($value && !request()->hasFile('work_prove_document')) {
                        $fail('The work_prove_document field is required when market_id is provided.');
                    }
                },
            ],
        ];
    }




    /**
     * Returns an array of error messages for the fields in the request.
     * The key is the field name and the value is the error message.
     */
    public function messages(): array
    {
        return [

            'date_of_birth.date' => 'Date of birth must be a valid date.',
            'date_of_birth.required' => 'Date of birth is required for collectors.',

            'identification_number.regex' => 'Identification number must start with 1 or 2 and be exactly 10 digits.',
            'identification_number.unique' => 'Identification number must be unique.',

        ];
    }
}
