@if($errors->any())

    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

<div class="mb-3">

    <label for="name" class="form-label">
        Manufacturer Name
    </label>

    <input type="text"
           name="name"
           id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $manufacturer->name ?? '') }}"
           maxlength="150"
           required>

    @error('name')

        <div class="invalid-feedback">
            {{ $message }}
        </div>

    @enderror

</div>

<div class="mb-3">

    <label for="description" class="form-label">
        Description
    </label>

    <textarea name="description"
              id="description"
              class="form-control @error('description') is-invalid @enderror"
              rows="5"
              maxlength="5000">{{ old('description', $manufacturer->description ?? '') }}</textarea>

    @error('description')

        <div class="invalid-feedback">
            {{ $message }}
        </div>

    @enderror

</div>