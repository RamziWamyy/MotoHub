<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\TestRideBooking;
use App\Models\Motorcycle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TestRideBookingController extends Controller
{
    public function index()
    {
        $bookings = TestRideBooking::with('motorcycle.manufacturer')
                                    ->latest()
                                    ->orderBy('id', 'desc')
                                    ->paginate(10);

        return view('management.test-ride-bookings.index',compact('bookings'));
    }

    public function show(TestRideBooking $booking)
    {
        $booking->load('motorcycle.manufacturer');

        $statuses = TestRideBooking::STATUSES;

        return view('management.test-ride-bookings.show',compact('booking', 'statuses') );
    }

    public function updateStatus( Request $request, TestRideBooking $booking)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(TestRideBooking::STATUSES)
            ]
        ]);

        DB::transaction(function () use ($booking, $validated) 
        {

            $motorcycle = Motorcycle::whereKey($booking->motorcycle_id)
                                    ->lockForUpdate()
                                    ->firstOrFail();

            $booking = TestRideBooking::whereKey($booking->id)
                                        ->lockForUpdate()
                                        ->firstOrFail();

            if ($validated['status'] === 'Confirmed' &&$booking->status !== 'Confirmed') 
            {

                if (!$motorcycle->is_active ||$motorcycle->stock_quantity <= 0) 
                {

                    throw ValidationException::withMessages([ 'status' =>'This motorcycle is no longer available for test rides.']);
                }

                if ($booking->requested_at->lessThanOrEqualTo(now())) 
                {

                    throw ValidationException::withMessages([ 'status' =>'A past appointment cannot be confirmed.']);
                }

                $conflict = TestRideBooking::where( 'motorcycle_id', $motorcycle->id)
                                        ->where('status', 'Confirmed')
                                        ->where( 'requested_at',$booking->getRawOriginal('requested_at'))
                                        ->where('id', '!=', $booking->id)
                                        ->exists();

                if ($conflict) 
                {
                    throw ValidationException::withMessages(['status' => 'Another test ride is already confirmed for this time slot.' ]);
                }
            }

            $booking->update($validated);

        });

        return redirect()
            ->route('management.test-ride-bookings.show', $booking)
            ->with('success', 'Booking status updated successfully.');
    }
}
