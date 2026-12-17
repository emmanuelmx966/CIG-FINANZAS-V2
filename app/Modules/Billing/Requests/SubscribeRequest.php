<?php

namespace App\Modules\Billing\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubscribeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'plan_code' => ['required', 'string', 'exists:plans,code'],
            'billing_cycle' => ['nullable', 'in:monthly,yearly'],
        ];
    }
}