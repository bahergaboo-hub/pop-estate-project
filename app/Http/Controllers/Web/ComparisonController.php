<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Services\PropertyComparisonService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComparisonController extends Controller
{
    public function list(Request $request, ?string $ids = null, ?PropertyComparisonService $comparisonService = null): View
    {
        $comparisonService ??= app(PropertyComparisonService::class);
        $ids = $this->comparisonIds($request, $ids, $comparisonService);
        $properties = $comparisonService->properties($ids);

        return view('comparison.index', [
            'properties' => $properties,
            'ids' => $ids,
            'rows' => $comparisonService->rows($properties),
            'maxProperties' => PropertyComparisonService::MAX_PROPERTIES,
        ]);
    }

    public function edit(
        Request $request,
        ?Property $property = null,
        ?PropertyComparisonService $comparisonService = null
    ): RedirectResponse {
        $comparisonService ??= app(PropertyComparisonService::class);

        if ($property) {
            $request->session()->put(
                'comparison_property_ids',
                $comparisonService->add($this->comparisonIds($request, null, $comparisonService), $property)
            );
        }

        return redirect()->route('comparison.list');
    }

    public function save(Request $request, ?PropertyComparisonService $comparisonService = null): RedirectResponse
    {
        $comparisonService ??= app(PropertyComparisonService::class);

        $validated = $request->validate([
            'property_ids' => ['nullable', 'array', 'max:4'],
            'property_ids.*' => ['nullable', 'string', 'max:64'],
        ]);

        $request->session()->put(
            'comparison_property_ids',
            $comparisonService->normalizeIds($validated['property_ids'] ?? [])
        );

        return redirect()->route('comparison.list');
    }

    public function delete(
        Request $request,
        ?Property $property = null,
        ?PropertyComparisonService $comparisonService = null
    ): RedirectResponse {
        $comparisonService ??= app(PropertyComparisonService::class);

        if ($property) {
            $request->session()->put(
                'comparison_property_ids',
                $comparisonService->remove($this->comparisonIds($request, null, $comparisonService), $property)
            );
        } else {
            $request->session()->forget('comparison_property_ids');
        }

        return redirect()->route('comparison.list');
    }

    protected function comparisonIds(
        Request $request,
        ?string $routeIds = null,
        ?PropertyComparisonService $comparisonService = null
    ): array {
        $comparisonService ??= app(PropertyComparisonService::class);
        $source = $request->query('ids', $request->session()->get('comparison_property_ids', []));

        if (empty($source) && filled($routeIds)) {
            $source = $routeIds;
        }

        return $comparisonService->normalizeIds($source);
    }
}
