<?php

namespace App\Services\General\Auth;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ValidateId
{
    /**
     * Validate a user ID.
     *
     * @param int $id The user ID to validate.
     *
     * @throws ValidationException If the validation fails.
     *
     * @return void
     */
    public static function validateUserId(int $id)
    {
        try {
            Validator::make(
                ['id' => $id],
                ['id' => ['required', 'integer', 'min:1', 'exists:users,id']]
            )->validate();
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 400);
        }
    }


    /**
     * Validate a collector ID.
     *
     * @param int $id The collector ID to validate.
     *
     * @throws ValidationException If the validation fails.
     *
     * @return void
     */
    public static function validateCollectorId(int $id)
    {
        try {
            Validator::make(
                ['id' => $id],
                ['id' => ['required', 'integer', 'min:1', 'exists:collectors,id']]
            )->validate();
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 400);
        }
    }

    /**
     * Validate a market ID.
     *
     * @param int $id The market ID to validate.
     *
     * @throws ValidationException If the validation fails.
     *
     * @return \Illuminate\Http\JsonResponse|void Returns a JSON response with error details if validation fails.
     */
    public static function validateMarketId(int $id)
    {
        try {
            Validator::make(
                ['id' => $id],
                ['id' => ['required', 'integer', 'min:1', 'exists:markets,id']]
            )->validate();
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 400);
        }
    }

    /**
     * Validate an admin ID.
     *
     * @param int $id The admin ID to validate.
     *
     * @throws ValidationException If the validation fails.
     *
     * @return \Illuminate\Http\JsonResponse|void Returns a JSON response with error details if validation fails.
     */
    public static function validateAdminId(int $id) // checks if the $id belongs to an existing admin
    {
        try {
            Validator::make(
                ['id' => $id],
                ['id' => ['required', 'integer', 'min:1', 'exists:admins,id']]
            )->validate();
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 400);
        }
    }
}
