<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Validates administrator updates to donation status. */
class UpdateDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return ['status' => ['required', 'in:confirmed,pending'], 'notes' => ['nullable', 'string', 'max:1000']];
    }
}
