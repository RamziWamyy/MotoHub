<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTestRideBookingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'booking.customer_name' => 'required|string|max:150',
            'booking.email' => 'required|email|max:254',
            'booking.phone' => 'required|string|max:30',
            'booking.requested_at' => 'required|date_format:Y-m-d\TH:i',
        ];
    }

    public function attributes(): array
    {
        return [
            'booking.customer_name' => 'customer name',
            'booking.email' => 'email address',
            'booking.phone' => 'phone number',
            'booking.requested_at' => 'requested appointment',
        ];
    }
}
