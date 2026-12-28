<?php

namespace App\Http\Requests;

use App\Http\Requests\Auth\AuthApiRequest;
use App\Models\CountryRestriction;
use App\Support\Locales;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class RegisterRequest extends AuthApiRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $role = $this->input('role', 'patient');
        $intent = $this->input('intent', $role === 'psychologist' ? 'draft' : 'submit');

        $name = trim((string) $this->input('name'));
        if ($role === 'psychologist' && $name === '') {
            $name = trim($this->input('first_name').' '.$this->input('last_name'));
        }

        $gender = $this->input('gender');
        $genderMap = [
            'male' => 'Male',
            'female' => 'Female',
            'other' => 'Other',
        ];
        if (is_string($gender) && isset($genderMap[strtolower($gender)])) {
            $gender = $genderMap[strtolower($gender)];
        } elseif (! is_string($gender) || trim($gender) === '') {
            $gender = null;
        }

        $licenseNumber = preg_replace('/\s+/', '', (string) $this->input('license_number'));

        $social = collect($this->input('social', []))->map(function ($row) {
            if (! is_array($row)) {
                return $row;
            }
            $row['url'] = $this->normalizeUrl($row['url'] ?? null);

            return $row;
        })->all();

        $documents = collect($this->file('documents', []))
            ->filter(fn ($file) => $file instanceof \Illuminate\Http\UploadedFile && $file->isValid())
            ->values()
            ->all();
        $this->files->set('documents', $documents);

        $this->merge([
            'role' => $role,
            'intent' => $role === 'psychologist' ? $intent : 'submit',
            'name' => $name !== '' ? $name : $this->input('name'),
            'locale' => $this->input('locale') ?: app()->getLocale(),
            'gender' => $gender,
            'license_number' => $licenseNumber !== '' ? $licenseNumber : null,
            'website' => $this->normalizeUrl($this->input('website')),
            'social' => $social,
            'country' => $role === 'patient' ? 'CH' : $this->input('country'),
        ]);
    }

    protected function normalizeUrl(mixed $value): ?string
    {
        $url = trim((string) $value);
        if ($url === '') {
            return null;
        }
        if (! preg_match('#^[a-z][a-z0-9+.-]*://#i', $url)) {
            $url = 'https://'.ltrim($url, '/');
        }

        return $url;
    }

    public function rules(): array
    {
        $password = config('security.password');
        $allowedCountryCodes = CountryRestriction::allowedOptions()->keys()->all();
        $isPatient = $this->input('role') === 'patient';
        $isPsychologist = $this->input('role') === 'psychologist';
        $isSubmit = $isPsychologist && $this->input('intent') === 'submit';

        $countryRules = ['nullable', 'string'];
        if ($isPatient) {
            $countryRules = ['required', 'string', 'in:CH'];
        } elseif ($isPsychologist) {
            $countryRules = ['nullable', 'string', 'max:100'];
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => array_filter([
                'required',
                'confirmed',
                'string',
                'min:'.($password['min_length'] ?? 10),
                $password['require_uppercase'] ? 'regex:/[A-Z]/' : null,
                $password['require_number'] ? 'regex:/[0-9]/' : null,
                $password['require_symbol'] ? 'regex:/[^A-Za-z0-9]/' : null,
            ]),
            'phone' => ['nullable', 'string', 'max:30'],
            'locale' => ['nullable', 'string', Locales::rule()],
            'role' => ['required', Rule::in(['patient', 'psychologist'])],
            'intent' => [Rule::in(['draft', 'submit'])],

            'date_of_birth' => [$isPatient ? 'required' : 'nullable', 'date', 'before:-18 years'],
            'gender' => ['nullable', 'string', 'max:50'],
            'country' => $countryRules,
            'resides_in_switzerland' => [$isPatient ? 'accepted' : 'sometimes'],

            // Legacy psychologist-only fields on the single-page form:
            // 'license_number' => ['required_if:role,psychologist', 'nullable', 'string', 'max:100'],
            // 'specialization' => [$isSubmit ? 'required' : 'nullable', 'string', 'max:255'],
            'license_number' => [
                $isSubmit ? 'required' : 'nullable',
                'digits:13',
                Rule::unique('professionals', 'license_number'),
            ],
            'specialization' => ['nullable', 'string', 'max:255'],
            'years_experience' => ['nullable', 'integer', 'min:0', 'max:70'],

            'first_name' => [$isPsychologist ? 'required' : 'nullable', 'string', 'max:255'],
            'last_name' => [$isPsychologist ? 'required' : 'nullable', 'string', 'max:255'],
            'title' => [$isPsychologist ? 'required' : 'nullable', 'string', 'max:100'],
            'website' => ['nullable', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'languages' => [$isSubmit ? 'required' : 'nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'specializations_text' => ['nullable', 'string', 'max:5000'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],

            'education' => [$isSubmit ? 'required' : 'nullable', 'array'],
            'education.*.degree' => ['nullable', 'string', 'max:255'],
            'education.*.institution' => ['nullable', 'string', 'max:255'],
            'education.*.field_of_study' => ['nullable', 'string', 'max:255'],
            'education.*.year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'education.*.description' => ['nullable', 'string', 'max:2000'],

            'social' => ['nullable', 'array'],
            'social.*.platform' => ['nullable', 'string', 'max:100', Rule::in(\App\Support\SocialPlatforms::values())],
            'social.*.url' => ['nullable', 'string', 'max:255'],

            'documents' => [$isSubmit ? 'required' : 'nullable', 'array', ...($isSubmit ? ['min:1'] : [])],
            'documents.*' => ['file', 'mimes:pdf', 'max:10240'],

            'accept_terms' => [($isPatient || $isSubmit) ? 'accepted' : 'sometimes'],
            'accept_privacy_policy' => [($isPatient || $isSubmit) ? 'accepted' : 'sometimes'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->has('email')) {
                foreach (array_keys($validator->errors()->messages()) as $key) {
                    if ($key !== 'email') {
                        $validator->errors()->forget($key);
                    }
                }

                return;
            }

            if ($this->input('role') !== 'psychologist' || $this->input('intent') !== 'submit') {
                return;
            }

            $hasEducation = collect($this->input('education', []))->contains(function ($row) {
                return is_array($row)
                    && filled($row['degree'] ?? null)
                    && filled($row['institution'] ?? null);
            });

            if (! $hasEducation) {
                $validator->errors()->add('education', __('frontend.psych_profile.verification_incomplete'));
            }

            $hasDocument = collect($this->file('documents', []))->contains(function ($file) {
                return $file instanceof \Illuminate\Http\UploadedFile && $file->isValid();
            });

            if (! $hasDocument) {
                $validator->errors()->add('documents', __('frontend.auth.psych_wizard.documents_required'));
            }
        });
    }
}
