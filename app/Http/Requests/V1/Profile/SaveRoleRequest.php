<?php

namespace App\Http\Requests\V1\Profile;

use App\Enums\Roles;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveRoleRequest extends FormRequest
{
    /**
     * If user is logged in
     * and, do not had role assigned then only request is allowed.
     */
    public function authorize(): bool
    {
        return $this->user()->roles->isEmpty();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'role' => ['required', Rule::in(Roles::toArray())],
        ];
    }
}
