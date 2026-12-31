<div class="row g-3">

    <div class="col-md-6">

        <label for="manufacturer_id" class="form-label">
            Manufacturer
        </label>

        <select name="manufacturer_id"
                id="manufacturer_id"
                class="form-select"
                required>

            <option value="">Select manufacturer</option>

            @foreach($manufacturers as $manufacturer)

                <option value="{{ $manufacturer->id }}"
                    @selected(old('manufacturer_id', $motorcycle->manufacturer_id ?? '') == $manufacturer->id)>

                    {{ $manufacturer->name }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="col-md-6">

        <label for="category_id" class="form-label">
            Category
        </label>

        <select name="category_id"
                id="category_id"
                class="form-select"
                required>

            <option value="">Select category</option>

            @foreach($categories as $category)

                <option value="{{ $category->id }}"
                    @selected(old('category_id', $motorcycle->category_id ?? '') == $category->id)>

                    {{ $category->name }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="col-md-6">

        <label for="name" class="form-label">Model Name</label>

        <input type="text"
               name="name"
               id="name"
               class="form-control"
               value="{{ old('name', $motorcycle->name ?? '') }}"
               maxlength="150"
               required>

    </div>

    <div class="col-md-6">

        <label for="model_year" class="form-label">Model Year</label>

        <input type="number"
               name="model_year"
               id="model_year"
               class="form-control"
               value="{{ old('model_year', $motorcycle->model_year ?? date('Y')) }}"
               min="1900"
               max="{{ date('Y') + 1 }}"
               required>

    </div>

    <div class="col-md-6">

        <label for="price" class="form-label">Price (€)</label>

        <input type="number"
               name="price"
               id="price"
               class="form-control"
               value="{{ old('price', $motorcycle->price ?? '') }}"
               min="0"
               max="99999999.99"
               step="0.01"
               required>

    </div>

    <div class="col-md-6">

        <label for="engine_cc" class="form-label">
            Engine Capacity (cc)
        </label>

        <input type="number"
               name="engine_cc"
               id="engine_cc"
               class="form-control"
               value="{{ old('engine_cc', $motorcycle->engine_cc ?? '') }}"
               min="1"
               max="10000"
               required>

    </div>

    <div class="col-md-6">

        <label for="power_kw" class="form-label">Power (kW)</label>

        <input type="number"
               name="power_kw"
               id="power_kw"
               class="form-control"
               value="{{ old('power_kw', $motorcycle->power_kw ?? '') }}"
               step="0.01"
               min="0.01"
               max="999.99"
               required>

    </div>

    <div class="col-md-6">

        <label for="weight_kg" class="form-label">Weight (kg)</label>

        <input type="number"
               name="weight_kg"
               id="weight_kg"
               class="form-control"
               value="{{ old('weight_kg', $motorcycle->weight_kg ?? '') }}"
               min="1"
               max="999.99"
               step="0.01"
               required>

    </div>

    <div class="col-md-6">

        <label for="stock_quantity" class="form-label">
            Stock Quantity
        </label>

        <input type="number"
               name="stock_quantity"
               id="stock_quantity"
               class="form-control"
               value="{{ old('stock_quantity', $motorcycle->stock_quantity ?? 0) }}"
               min="0"
               max="10000"
               required>

    </div>

    <div class="col-12">

        <label for="description" class="form-label">Description</label>

        <textarea name="description"
                  id="description"
                  class="form-control"
                  rows="5"
                  maxlength="5000"
                  required>{{ old('description', $motorcycle->description ?? '') }}</textarea>

    </div>

    <div class="col-12">

        <label class="form-label fw-bold">
            Licence Categories
        </label>

        <input type="hidden"
            name="licence_selection_present"
            value="1">

        @php
            $selectedLicenceIds = old('licence_selection_present')
                ? (array) old('licence_category_ids', [])
                : (isset($motorcycle)
                    ? $motorcycle->licenceCategories->modelKeys()
                    : []);
        @endphp

        @foreach($licenceCategories as $licence)

            <div class="form-check">

                <input type="checkbox"
                    name="licence_category_ids[]"
                    id="licence_{{ $licence->id }}"
                    value="{{ $licence->id }}"
                    class="form-check-input"
                    @checked(in_array(
                        $licence->id,
                        $selectedLicenceIds
                    ))>

                <label class="form-check-label"
                    for="licence_{{ $licence->id }}">

                    {{ $licence->code }} - {{ $licence->name }}

                </label>

            </div>

        @endforeach

    </div>

    <div class="col-12">

        <input type="hidden" name="is_active" value="0">

        <div class="form-check">

            <input type="checkbox"
                   name="is_active"
                   id="is_active"
                   class="form-check-input"
                   value="1"
                   @checked(old('is_active', $motorcycle->is_active ?? true))>

            <label for="is_active" class="form-check-label">
                Active Motorcycle
            </label>

        </div>

    </div>

    <div class="col-12">

        <input type="hidden" name="is_featured" value="0">

        <div class="form-check">

            <input type="checkbox"
                   name="is_featured"
                   id="is_featured"
                   class="form-check-input"
                   value="1"
                   @checked(old('is_featured', $motorcycle->is_featured ?? false))>

            <label for="is_featured" class="form-check-label">
                Featured Motorcycle
            </label>

        </div>

    </div>

</div>