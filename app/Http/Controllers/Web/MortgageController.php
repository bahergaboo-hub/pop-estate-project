<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Services\MortgageCalculatorService;
use App\Services\RoiCalculatorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MortgageController extends Controller
{
    public function list(Request $request, ?Property $property = null): View
    {
        return view('mortgage.index', [
            'property' => $property,
            'calculation' => $request->session()->get('mortgage.calculation'),
            'roi' => $request->session()->get('mortgage.roi'),
        ]);
    }

    public function edit(Request $request, ?Property $property = null): View
    {
        return $this->list($request, $property);
    }

    public function save(
        Request $request,
        ?Property $property = null,
        ?MortgageCalculatorService $mortgageCalculatorService = null,
        ?RoiCalculatorService $roiCalculatorService = null
    ): View {
        $validated = $request->validate([
            'principal' => ['required', 'numeric', 'min:0'],
            'annual_rate' => ['required', 'numeric', 'min:0'],
            'term_years' => ['required', 'integer', 'min:1', 'max:50'],
            'balloon_payment' => ['nullable', 'numeric', 'min:0'],
            'down_payment' => ['nullable', 'numeric', 'min:0'],
            'monthly_rent' => ['nullable', 'numeric', 'min:0'],
            'monthly_expenses' => ['nullable', 'numeric', 'min:0'],
        ]);

        $mortgageCalculatorService ??= app(MortgageCalculatorService::class);
        $roiCalculatorService ??= app(RoiCalculatorService::class);

        $calculation = $mortgageCalculatorService->calculate(
            (float) $validated['principal'],
            (float) $validated['annual_rate'],
            (int) $validated['term_years'],
            (float) ($validated['balloon_payment'] ?? 0)
        );

        $roi = null;

        if (filled($validated['monthly_rent'] ?? null)) {
            $roi = $roiCalculatorService->calculate(
                (float) $validated['principal'],
                (float) ($validated['down_payment'] ?? 0),
                (float) $validated['monthly_rent'],
                (float) ($validated['monthly_expenses'] ?? 0)
            );
        }

        $request->session()->put('mortgage.calculation', $calculation);
        $request->session()->put('mortgage.roi', $roi);

        return view('mortgage.index', [
            'property' => $property,
            'calculation' => $calculation,
            'roi' => $roi,
        ]);
    }

    public function delete(Request $request): RedirectResponse
    {
        $request->session()->forget(['mortgage.calculation', 'mortgage.roi']);

        return redirect()->route('mortgage.list');
    }
}
