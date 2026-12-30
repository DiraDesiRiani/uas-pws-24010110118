<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isPut = $this->isMethod('put');

        return [
            'name' => [$isPut ? 'required' : 'sometimes', 'string', 'max:255'],
            'hourly_rate' => [$isPut ? 'required' : 'sometimes', 'integer', 'min:0'],
            'capacity' => [$isPut ? 'required' : 'sometimes', 'integer', 'min:1'],
            'facilities' => [$isPut ? 'required' : 'sometimes', 'string'],
            'status' => [$isPut ? 'required' : 'sometimes', 'in:available,maintenance'],
        ];
    }
}