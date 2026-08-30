<?php

namespace App\Http\Requests\Admin\Salon;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SalonUpdateRequest extends FormRequest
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
            'description' => 'required|string',
            'small_desc' => 'required|string',
            'address' => 'required|string',
            'phone' => 'required|string',
            'salon_owner_id ' =>'nullable|integer|exists:salon_owners,id',
            'image' => 'nullable|image|mimes:jpeg,png,webp,jpg,gif,svg',
            'video' => 'nullable|mimes:mp4|max:60000',
            'city_id' => 'required|integer|exists:cities,id',
            'state_id' => 'required|integer|exists:states,id',
        ];
    }
}
