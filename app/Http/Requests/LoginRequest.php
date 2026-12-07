<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Validates credentials submitted to the session login endpoint. */
class LoginRequest extends FormRequest
{
    /** Allows guests to submit login credentials. */
    public function authorize(): bool
    {
        return true;
    }

    /** Returns the login validation contract. */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }
}
