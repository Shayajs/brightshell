<?php

namespace App\Http\Requests;

use App\Support\AvailabilityService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function isHoneypotTriggered(): bool
    {
        return filled($this->input('website'));
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $keys = array_column(app(AvailabilityService::class)->halfDays(), 'key');

        return [
            'website' => ['nullable', 'string', 'max:0'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'message' => ['required', 'string', 'max:2000'],
            'half_days' => ['required', 'array', 'min:1'],
            'half_days.*' => ['required', 'string', Rule::in($keys)],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'first_name.required' => 'Votre prénom est requis.',
            'last_name.required' => 'Votre nom est requis.',
            'email.required' => 'Votre adresse e-mail est requise.',
            'email.email' => 'L’adresse e-mail saisie n’est pas valide.',
            'message.required' => 'Décrivez brièvement votre besoin.',
            'message.max' => 'Votre message dépasse la longueur maximale autorisée.',
            'half_days.required' => 'Choisissez au moins une demi-journée.',
            'half_days.min' => 'Choisissez au moins une demi-journée.',
            'half_days.*.in' => 'Une des demi-journées choisies n’est plus proposée.',
        ];
    }
}
