<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Motorcycle;
use App\Http\Requests\StoreTestRideBookingRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class TestRideBookingController extends Controller
{
    public function store( StoreTestRideBookingRequest $request,string $slug)
    {
        $motorcycle = Motorcycle::where('slug', $slug)
                                ->where('is_active', true)
                                ->firstOrFail();

        if ($motorcycle->stock_quantity <= 0)
         {

            throw ValidationException::withMessages([ 'booking.requested_at' => 'This motorcycle is currently unavailable for test rides.']);
        }

        $validated = $request->validated()['booking'];

        $requestedAt = Carbon::createFromFormat(
            '!Y-m-d\TH:i',
            $validated['requested_at'],
            'Europe/Malta'
        );

        if ($requestedAt->lessThanOrEqualTo(now())) 
        {

            throw ValidationException::withMessages(['booking.requested_at' =>'The appointment must be in the future.']);
        }

        if ($requestedAt->minute % 30 !== 0) 
        {

            throw ValidationException::withMessages([ 'booking.requested_at' =>'Please select a 30-minute appointment slot.']);
        }

        $validated['requested_at'] = $requestedAt->utc() ->format('Y-m-d H:i:s');

        $validated['status'] = 'Pending';

        $motorcycle->testRideBookings()->create($validated);

        return redirect()
            ->route('motorcycles.show', $motorcycle->slug)
            ->with(
                'booking_success',
                'Your test ride request has been submitted successfully.'
            );
    }
}
