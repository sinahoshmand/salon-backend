<?php

namespace App\Http\Requests\Admin\Menu;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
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
             'name_fa' => 'nullable|string|max:255',
             'href' => 'required|string|max:255',
             'status' => 'required|numeric|in:0,1',
             'order' => 'required|numeric|min:1',
        ];
    }
}
