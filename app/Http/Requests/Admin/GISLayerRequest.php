<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GISLayerRequest extends FormRequest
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
            'layer_name'   => 'required|string|max:150',
            'layer_type'   => 'required|in:marker,polygon,polyline',
            'geojson_data' => 'nullable|string',
            'description'  => 'nullable|string',
            'color_code'   => 'nullable|string|max:20',
            'is_active'    => 'sometimes|boolean',
        ];
    }
}
