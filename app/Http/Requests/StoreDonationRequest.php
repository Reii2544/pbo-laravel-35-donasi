<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validates donor-submitted donation data. */
class StoreDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['admin', 'donatur'], true);
    }

    public function rules(): array
    {
        return [
            'user_id' => [
                $this->user()?->role === 'admin' ? 'required' : 'nullable',
                Rule::exists('users', 'id')->where('role', 'donatur'),
            ],
            'campaign_id' => ['required', 'exists:campaigns,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_method' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
