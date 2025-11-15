<?php

namespace App\Http\Requests\V1\Profile;

use App\Enums\Roles;
use Illuminate\Foundation\Http\FormRequest;

class SaveTeacherProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasRole(Roles::Teacher->value);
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
            'dob' => [$opt, 'date', 'before:today'],
            'gender' => [$opt, 'in:male,female,other'],

            'phone' => [$opt, 'string', 'max:20'],
            'address' => [$opt, 'string', 'max:500'],

            'subject' => [$opt, 'string', 'max:255'],
            'experienceYears' => [$opt, 'integer', 'min:0', 'max:80'],
            'qualification' => [$opt, 'string', 'max:255'],
            'bio' => ['sometimes', 'string', 'max:1000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $profile = null;
        if (! $this->experienceYears) {
            $profile = $this->user()->teacherProfile;
        }

        $this->merge([
            'experienceYears' => $this->experienceYears ?? $profile?->experience_years,
        ]);
    }
}
