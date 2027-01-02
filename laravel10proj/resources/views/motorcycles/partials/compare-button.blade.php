@if(in_array($motorcycle->id, session('comparison_ids', [])))

    <a href="{{ route('comparison.index') }}"
       class="btn btn-success btn-sm w-100">

        View Comparison

    </a>

@else

    <form method="POST"
          action="{{ route('comparison.store', $motorcycle->slug) }}">

        @csrf

        <button type="submit"
                class="btn btn-outline-dark btn-sm w-100">

            + Add to Comparison

        </button>

    </form>

@endif