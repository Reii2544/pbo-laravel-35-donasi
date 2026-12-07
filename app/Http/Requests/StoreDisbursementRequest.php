<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Validates administrator-created fund disbursements. */
class StoreDisbursementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return ['campaign_id' => ['required', 'exists:campaigns,id'], 'recipient_name' => ['required', 'string', 'max:255'], 'recipient_category' => ['required', 'string', 'max:100'], 'amount' => ['required', 'numeric', 'gt:0'], 'disbursed_at' => ['required', 'date'], 'notes' => ['nullable', 'string', 'max:1000']];
    }
}
