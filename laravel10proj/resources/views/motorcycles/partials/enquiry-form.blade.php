<div class="card shadow-sm border-0 mt-4">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-3">
            Interested in this motorcycle?
        </h4>

        <p class="text-muted">
            Contact us for more information.
        </p>

        @if(session('enquiry_success'))

            <div class="alert alert-success">
                {{ session('enquiry_success') }}
            </div>

        @endif

        <form method="POST"
              action="{{ route('motorcycles.enquiries.store', $motorcycle->slug) }}">

            @csrf

            <div class="mb-3">

                <label for="enquiry_name" class="form-label">
                    Full Name
                </label>

                <input type="text"
                       name="enquiry[customer_name]"
                       id="enquiry_name"
                       class="form-control @error('enquiry.customer_name') is-invalid @enderror"
                       value="{{ old('enquiry.customer_name') }}"
                       maxlength="150"
                       required>

                @error('enquiry.customer_name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-3">

                <label for="enquiry_email" class="form-label">
                    Email
                </label>

                <input type="email"
                       name="enquiry[email]"
                       id="enquiry_email"
                       class="form-control @error('enquiry.email') is-invalid @enderror"
                       value="{{ old('enquiry.email') }}"
                       maxlength="254"
                       required>

                @error('enquiry.email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-3">

                <label for="enquiry_phone" class="form-label">
                    Phone (Optional)
                </label>

                <input type="tel"
                       name="enquiry[phone]"
                       id="enquiry_phone"
                       class="form-control @error('enquiry.phone') is-invalid @enderror"
                       value="{{ old('enquiry.phone') }}"
                       maxlength="30">

                @error('enquiry.phone')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-3">

                <label for="enquiry_message" class="form-label">
                    Message
                </label>

                <textarea name="enquiry[message]"
                          id="enquiry_message"
                          class="form-control @error('enquiry.message') is-invalid @enderror"
                          rows="5"
                          minlength="10"
                          maxlength="2000"
                          required>{{ old('enquiry.message') }}</textarea>

                @error('enquiry.message')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <button type="submit"
                    class="btn btn-danger">

                Send Enquiry

            </button>

        </form>

    </div>

</div>