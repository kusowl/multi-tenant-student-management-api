<?php

namespace App\Http\Requests\V1\Profile;

use App\Enums\Roles;
use Illuminate\Foundation\Http\FormRequest;

class SaveInstituteProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasRole(Roles::Institute->value);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $opt = $this->isMethod('patch') ? 'sometimes|required' : 'required';

        return [
            'image' => ['sometimes', 'file', 'image', 'max:2048'],
            'instituteName' => [$opt, 'string', 'max:255'],
            'registrationNumber' => [$opt, 'string', 'max:100'],
            'ownerName' => [$opt, 'string', 'max:255'],
            'phone' => [$opt, 'string', 'max:20'],
            'address' => [$opt, 'string', 'max:500'],
            'establishedYear' => [$opt, 'integer', 'min:1800', 'max:'.date('Y')],
            'website' => ['sometimes', 'url', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $profile = null;
        if (! $this->instituteName || ! $this->registrationNumber || $this->ownerName || $this->establishedYear) {
            $profile = $this->user()->instituteProfile;
        }

        $this->merge([
            'institute_name' => $this->instituteName ?? $profile?->institute_name,
            'registration_number' => $this->registrationNumber ?? $profile?->registration_number,
            'owner_name' => $this->ownerName ?? $profile?->owner_name,
            'established_year' => $this->establishedYear ?? $profile?->established_year,
        ]);
    }
}
