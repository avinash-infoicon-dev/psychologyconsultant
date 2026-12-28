<?php

namespace App\Http\Requests;

use App\Http\Requests\Profile\ProfileApiRequest;
use App\Support\Locales;

class UpdateProfileRequest extends ProfileApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $gender = strtolower(trim((string) $this->input('gender')));
        $map = [
            'male' => 'male',
            'homme' => 'male',
            'female' => 'female',
            'femme' => 'female',
            'other' => 'other',
            'autre' => 'other',
        ];

        if ($this->exists('gender')) {
            $this->merge([
                'gender' => $map[$gender] ?? ($gender === '' ? null : $gender),
            ]);
        }
    }

    public function rules(): array
    {
        $user = $this->user();

        $common = [
            'name' => ['sometimes', 'string', 'max:255'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:30'],
            'locale' => ['sometimes', 'string', Locales::rule()],
        ];

        if ($user->isPatient()) {
            return array_merge($common, [
                'avatar_image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
                'date_of_birth' => ['sometimes', 'date', 'before:-18 years'],
                'gender' => ['sometimes', 'nullable', 'string', 'in:male,female,other'],
                'address' => ['sometimes', 'nullable', 'string', 'max:255'],
                'postal_code' => ['sometimes', 'nullable', 'string', 'max:20'],
                'city' => ['sometimes', 'nullable', 'string', 'max:255'],
            ]);
        }

        if ($user->isPsychologist()) {
            return array_merge($common, [
                'specialization' => ['sometimes', 'nullable', 'string', 'max:255'],
                'bio' => ['sometimes', 'nullable', 'string', 'max:5000'],
                'years_experience' => ['sometimes', 'integer', 'min:0', 'max:70'],
                'is_accepting_patients' => ['sometimes', 'boolean'],
                'languages' => ['sometimes', 'array'],
                'languages.*' => ['string', Locales::rule()],
            ]);
        }

        return $common;
    }
}
