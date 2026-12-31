<div class="card shadow-sm">

    <div class="card-body">

        <h4 class="fw-bold mb-4">Filters</h4>

        <form method="GET"
              action="{{ route('motorcycles.index') }}">

            {{-- Manufacturer --}}
            <div class="mb-3">

                <label for="manufacturer" class="form-label">
                    Manufacturer
                </label>

                <select name="manufacturer"
                        id="manufacturer"
                        class="form-select">

                    <option value="">All manufacturers</option>

                    @foreach($manufacturers as $manufacturer)

                        <option value="{{ $manufacturer->slug }}"
                            @selected(($filters['manufacturer'] ?? '') === $manufacturer->slug)>

                            {{ $manufacturer->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- Category --}}
            <div class="mb-3">

                <label for="category" class="form-label">
                    Category
                </label>

                <select name="category"
                        id="category"
                        class="form-select">

                    <option value="">All categories</option>

                    @foreach($categories as $category)

                        <option value="{{ $category->slug }}"
                            @selected(($filters['category'] ?? '') === $category->slug)>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- Licence --}}
            <div class="mb-3">

                <label for="licence" class="form-label">
                    Licence Category (Demo)
                </label>

                <select name="licence"
                        id="licence"
                        class="form-select">

                    <option value="">All licences</option>

                    @foreach($licenceCategories as $licence)

                        <option value="{{ $licence->code }}"
                            @selected(($filters['licence'] ?? '') === $licence->code)>

                            {{ $licence->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- Maximum Price --}}
            <div class="mb-3">

                <label for="max_price" class="form-label">
                    Maximum Price (€)
                </label>

                <input type="number"
                       name="max_price"
                       id="max_price"
                       class="form-control"
                       min="0"
                       max="99999999.99"
                       step="0.01"
                       value="{{ $filters['max_price'] ?? '' }}"
                       placeholder="Example: 8000">

            </div>

            {{-- Engine Capacity --}}
            <div class="mb-3">

                <label for="max_engine_cc" class="form-label">
                    Maximum Engine Capacity (cc)
                </label>

                <input type="number"
                       name="max_engine_cc"
                       id="max_engine_cc"
                       class="form-control"
                       min="1"
                       max="10000"
                       value="{{ $filters['max_engine_cc'] ?? '' }}"
                       placeholder="Example: 500">

            </div>

            {{-- Sorting --}}
            <div class="mb-4">

                <label for="sort" class="form-label">
                    Sort By
                </label>

                <select name="sort"
                        id="sort"
                        class="form-select">

                    <option value="newest"
                        @selected(($filters['sort'] ?? 'newest') === 'newest')>
                        Newest Listings
                    </option>

                    <option value="price_asc"
                        @selected(($filters['sort'] ?? '') === 'price_asc')>
                        Price: Low to High
                    </option>

                    <option value="price_desc"
                        @selected(($filters['sort'] ?? '') === 'price_desc')>
                        Price: High to Low
                    </option>

                    <option value="engine_asc"
                        @selected(($filters['sort'] ?? '') === 'engine_asc')>
                        Engine: Low to High
                    </option>

                    <option value="engine_desc"
                        @selected(($filters['sort'] ?? '') === 'engine_desc')>
                        Engine: High to Low
                    </option>

                </select>

            </div>

            <button type="submit"
                    class="btn btn-danger w-100 mb-2">

                Apply Filters

            </button>

            <a href="{{ route('motorcycles.index') }}"
               class="btn btn-outline-secondary w-100">

                Reset Filters

            </a>

        </form>

    </div>

</div>