<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isPut = $this->isMethod('put');

        return [
            'user_id' => [$isPut ? 'required' : 'sometimes', 'integer', 'exists:users,id'],
            'room_id' => [$isPut ? 'required' : 'sometimes', 'integer', 'exists:rooms,id'],
            'booking_date' => [$isPut ? 'required' : 'sometimes', 'date'],
            'start_time' => [$isPut ? 'required' : 'sometimes', 'date_format:H:i:s'],
            'end_time' => [$isPut ? 'required' : 'sometimes', 'date_format:H:i:s'],
            'duration_hours' => [$isPut ? 'required' : 'sometimes', 'integer', 'min:1'],
            'total_price' => [$isPut ? 'required' : 'sometimes', 'integer', 'min:0'],
            'status' => [$isPut ? 'required' : 'sometimes', 'in:pending,confirmed,completed,cancelled'],
            'notes' => ['nullable', 'string'],
        ];
    }
}