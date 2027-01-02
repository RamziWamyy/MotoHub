<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use App\Http\Requests\StoreEnquiryRequest;

class EnquiryController extends Controller
{
    public function store( StoreEnquiryRequest $request,string $slug
    )
    {
        $motorcycle = Motorcycle::where('slug', $slug)
                                ->where('is_active', true)
                                ->firstOrFail();

        $validated = $request->validated()['enquiry'];

        $validated['status'] = 'Pending';

        $motorcycle->enquiries()->create($validated);

        return redirect()
            ->route('motorcycles.show', $motorcycle->slug)
            ->with(
                'enquiry_success',
                'Your enquiry has been submitted successfully.'
            );
    }
}
