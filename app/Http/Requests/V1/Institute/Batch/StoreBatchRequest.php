<?php

namespace App\Http\Requests\V1\Institute\Batch;

use App\Enums\BatchModes;
use App\Enums\BatchPermissions;
use App\Enums\BatchStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreBatchRequest extends FormRequest
{
    /**
     * Check if user has permission to create batch
     */
    public function authorize(): bool
    {
        return Auth::user()->hasPermissionTo(BatchPermissions::CreateBatch);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<string|ValidationRule>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100',
                Rule::unique('batches')->where(fn ($query) => $query->where('institute_profile_id', Auth::user()->instituteProfile->id)),
            ],
            'description' => ['required', 'string', 'min:3', 'max:300'],
            'image' => ['sometimes', 'file', 'image', 'max:2048'],
            'capacity' => ['required', 'numeric:strict', 'min:1', 'max:1000'],
            'mode' => ['required', Rule::in(BatchModes::toArray())],
            'status' => ['required', Rule::in(BatchStatus::toArray())],
            'duration' => ['required', 'numeric:strict', 'min:0', 'max:120'],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['sometimes', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'current_price' => ['required', 'numeric:strict', 'min:0'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'current_price' => $this->currentPrice,
        ]);
    }
}
