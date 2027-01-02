<div class="card shadow-sm border-0 mt-4">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-3">Book a Test Ride</h4>

        @if(session('booking_success'))

            <div class="alert alert-success">
                {{ session('booking_success') }}
            </div>

        @endif

        @if($motorcycle->stock_quantity > 0)

            <form method="POST"
                  action="{{ route('motorcycles.test-ride-bookings.store', $motorcycle->slug) }}">

                @csrf

                <div class="mb-3">

                    <label for="booking_name" class="form-label">
                        Full Name
                    </label>

                    <input type="text"
                           name="booking[customer_name]"
                           id="booking_name"
                           class="form-control @error('booking.customer_name') is-invalid @enderror"
                           value="{{ old('booking.customer_name') }}"
                           maxlength="150"
                           required>

                    @error('booking.customer_name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="mb-3">

                    <label for="booking_email" class="form-label">
                        Email
                    </label>

                    <input type="email"
                           name="booking[email]"
                           id="booking_email"
                           class="form-control @error('booking.email') is-invalid @enderror"
                           value="{{ old('booking.email') }}"
                           maxlength="254"
                           required>

                    @error('booking.email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="mb-3">

                    <label for="booking_phone" class="form-label">
                        Phone
                    </label>

                    <input type="tel"
                           name="booking[phone]"
                           id="booking_phone"
                           class="form-control @error('booking.phone') is-invalid @enderror"
                           value="{{ old('booking.phone') }}"
                           maxlength="30"
                           required>

                    @error('booking.phone')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="mb-3">

                    <label for="requested_at" class="form-label">
                        Preferred Date and Time
                    </label>

                    <input type="datetime-local"
                           name="booking[requested_at]"
                           id="requested_at"
                           class="form-control @error('booking.requested_at') is-invalid @enderror"
                           value="{{ old('booking.requested_at') }}"
                           min="{{ now('Europe/Malta')->startOfDay()->format('Y-m-d\TH:i') }}"
                           step="1800"
                           required>

                    <div class="form-text">
                        Select a future 30-minute slot using Malta local time.
                        Your appointment requires dealership confirmation.
                    </div>

                    @error('booking.requested_at')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <button type="submit"
                        class="btn btn-danger">

                    Request Test Ride

                </button>

            </form>

        @else

            <div class="alert alert-warning mb-0">

                Test rides are currently unavailable
                for this motorcycle.

            </div>

        @endif

    </div>

</div>