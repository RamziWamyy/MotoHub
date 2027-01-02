<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use Illuminate\Http\Request;

class MotorcycleComparisonController extends Controller
{
    private const MAX_MOTORCYCLES = 3;

    public function index(Request $request)
    {
        $ids = $this->getActiveComparisonIds($request);

        $motorcycles = Motorcycle::with(['manufacturer','category','images','licenceCategories'])
                                ->whereIn('id', $ids)
                                ->where('is_active', true)
                                ->get();

        $lowestPrice = $motorcycles->min('price');

        return view('motorcycles.compare', compact('motorcycles','lowestPrice'));
    }

    public function store(Request $request, Motorcycle $motorcycle)
    {
        if (!$motorcycle->is_active) 
        {

            return back()->with('comparison_error','This motorcycle is no longer available for comparison.');
        }

        $ids = $this->getActiveComparisonIds($request);

        if (in_array($motorcycle->id, $ids)) 
        {

            return back()->with('comparison_error', 'This motorcycle is already in your comparison.');
        }

        if (count($ids) >= self::MAX_MOTORCYCLES) 
        {

            return back()->with( 'comparison_error','You can only compare up to three motorcycles.' );
        }

        $ids[] = $motorcycle->id;

        $request->session()->put('comparison_ids', $ids);

        return back()->with( 'comparison_success', 'Motorcycle added to your comparison.' );
    }

    public function destroy(Request $request, int $id)
    {
        $ids = $this->getActiveComparisonIds($request);

        $ids = array_values(array_filter($ids,fn ($motorcycleId) => $motorcycleId != $id));

        $request->session()->put('comparison_ids', $ids);

        return redirect()
            ->route('comparison.index')
            ->with(
                'comparison_success',
                'Motorcycle removed from comparison.'
            );
    }

    public function clear(Request $request)
    {
        $request->session()->forget('comparison_ids');

        return redirect()
            ->route('comparison.index')
            ->with(
                'comparison_success',
                'Comparison cleared successfully.'
            );
    }

    private function getActiveComparisonIds(Request $request): array
    {
        $ids = $request->session()->get('comparison_ids', []);

        $activeIds = Motorcycle::whereIn('id', $ids)
                                ->where('is_active', true)
                                ->pluck('id')
                                ->all();

        $request->session()->put('comparison_ids', $activeIds);

        return $activeIds;
    }
}
