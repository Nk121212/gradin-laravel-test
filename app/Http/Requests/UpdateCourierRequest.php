<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCourierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $courierId = $this->route('courier')->id ?? $this->route('courier');

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'unique:couriers,email,' . $courierId, 'max:255'],
            'phone' => ['sometimes', 'required', 'string', 'max:20'],
            'vehicle_type' => ['sometimes', 'required', 'string', 'max:50'],
            'level' => ['sometimes', 'required', 'integer', 'between:1,5'],
            'address' => ['sometimes', 'required', 'string'],
            'is_active' => ['sometimes', 'boolean'],
            'registered_at' => ['sometimes', 'required', 'date'],
        ];
    }
}
