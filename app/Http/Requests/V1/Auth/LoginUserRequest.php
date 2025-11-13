<?php

namespace App\Http\Requests\V1\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginUserRequest extends FormRequest
{
    /**
     *  Only users that are not logged in can make this request.
     */
    public function authorize(): bool
    {
        return auth('sanctum')->guest();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'min:3', 'max:256', 'email'],
            'password' => ['required', 'min:6', 'max:50'],
        ];
    }
}
