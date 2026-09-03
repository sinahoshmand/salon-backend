<?php

namespace App\Http\Requests\Admin\Salon\Staff;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StaffRequest extends FormRequest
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
        return [
            'name' => 'required|string|max:255',
            'job_title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|numeric|in:0,1',
            'salon_id' => 'required|numeric|exists:salons,id',
            'tiktok' => 'nullable|url',
            'whatsapp' => 'nullable|url',
            'instagram' => 'nullable|url',
        ];
    }
}
