<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validates campaign updates by administrators. */
class UpdateCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return ['campaign_category_id' => ['required', 'exists:campaign_categories,id'], 'title' => ['required', 'string', 'max:255'], 'slug' => ['required', 'string', 'max:255', Rule::unique('campaigns', 'slug')->ignore($this->route('campaign'))], 'type' => ['required', 'in:zakat,social'], 'description' => ['required', 'string'], 'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'], 'remove_image' => ['nullable', 'boolean'], 'status' => ['required', 'in:active,closed'], 'target_amount' => ['required', 'numeric', 'gt:0'], 'deadline' => ['nullable', 'date']];
    }
}
