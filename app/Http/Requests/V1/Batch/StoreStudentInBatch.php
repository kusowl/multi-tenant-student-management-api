<?php

namespace App\Http\Requests\V1\Batch;

use App\Enums\BatchPermissions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreStudentInBatch extends FormRequest
{
    /**
     * Check User has permission to add student to batch.
     */
    public function authorize(): bool
    {
        return Auth::user()->hasPermissionTo(BatchPermissions::AddStudents);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer', 'exists:student_profiles,id'],
        ];
    }
}
