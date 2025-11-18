<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\BookingStatus;

class UpdateBookingRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'status' => [
                'sometimes',
                'required',
                Rule::in([
                    BookingStatus::CONFIRMED,
                    BookingStatus::CANCELLED,
                ]),
            ],
            // Add other fields that can be updated
        ];
    }
}