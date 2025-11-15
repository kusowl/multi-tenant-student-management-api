<?php

namespace App\Http\Requests\V1\Profile;

use App\Enums\Roles;
use Illuminate\Foundation\Http\FormRequest;

class SaveStudentProfileRequest extends FormRequest
{
    /**
     * Users with role 'student' can only make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasRole(Roles::Student->value);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // If PATCH request → make fields optional but required if present
        $sometimesOrRequired = $this->isMethod('patch') ? 'sometimes|required' : 'required';

        return [
            'image' => ['sometimes', 'file', 'image', 'max:2048'],
            'dob' => [$sometimesOrRequired, 'date', 'before:today'],
            'gender' => [$sometimesOrRequired, 'in:male,female,other'],

            'phone' => [$sometimesOrRequired, 'string', 'max:20'],
            'address' => [$sometimesOrRequired, 'string', 'max:500'],

            'grade' => [$sometimesOrRequired, 'string', 'max:50'],
            'school' => [$sometimesOrRequired, 'string', 'max:255'],

            'parentName' => [$sometimesOrRequired, 'string', 'max:255'],
            'parentPhone' => [$sometimesOrRequired, 'string', 'max:20'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $profile = null;
        if (! $this->parentName || ! $this->parentPhone) {
            $profile = $this->user()->studentProfile;
        }

        $this->merge([
            'parent_name' => $this->parentName ?? $profile?->parent_name,
            'parent_phone' => $this->parentPhone ?? $profile?->parent_phone,
        ]);
    }
}
