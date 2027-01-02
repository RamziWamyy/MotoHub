<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    public function index()
    {
        $enquiries = Enquiry::with('motorcycle.manufacturer')
                            ->latest()
                            ->orderBy('id', 'desc')
                            ->paginate(10);

        return view('management.enquiries.index', compact('enquiries') );
    }

    public function show(Enquiry $enquiry)
    {
        $enquiry->load('motorcycle.manufacturer');

        $statuses = Enquiry::STATUSES;

        return view( 'management.enquiries.show',compact('enquiry', 'statuses'));
    }

    public function updateStatus( Request $request,Enquiry $enquiry )
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(Enquiry::STATUSES)
            ]
        ]);

        $enquiry->update($validated);

        return redirect()
            ->route('management.enquiries.show', $enquiry)
            ->with(
                'success',
                'Enquiry status updated successfully.'
            );
    }
}
