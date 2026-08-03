<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GISMarkerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()?->role === \App\Enums\UserRole::ADMINISTRATOR;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'facility_name'        => 'required|string|max:150',
            'facility_category_id' => 'required|exists:facility_categories,id',
            'latitude'             => 'required|numeric|between:-90,90',
            'longitude'            => 'required|numeric|between:-180,180',
            'description'          => 'nullable|string',
            'address'              => 'nullable|string',
            'image'                => 'nullable|string',
        ];
    }
}
