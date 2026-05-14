<?php

namespace App\Services;

class RoiCalculatorService
{
    /**
     * @return array{
     *     purchase_price: float,
     *     down_payment: float,
     *     monthly_rent: float,
     *     monthly_expenses: float,
     *     annual_net_income: float,
     *     total_investment: float,
     *     roi_percent: float,
     *     cap_rate_percent: float
     * }
     */
    public function calculate(
        float $purchasePrice,
        float $downPayment,
        float $monthlyRent,
        float $monthlyExpenses = 0.0
    ): array {
        $annualNetIncome = (($monthlyRent - $monthlyExpenses) * 12);
        $totalInvestment = max(0.01, $downPayment);
        $roiPercent = ($annualNetIncome / $totalInvestment) * 100;
        $capRatePercent = ($annualNetIncome / max(0.01, $purchasePrice)) * 100;

        return [
            'purchase_price' => round($purchasePrice, 2),
            'down_payment' => round($downPayment, 2),
            'monthly_rent' => round($monthlyRent, 2),
            'monthly_expenses' => round($monthlyExpenses, 2),
            'annual_net_income' => round($annualNetIncome, 2),
            'total_investment' => round($totalInvestment, 2),
            'roi_percent' => round($roiPercent, 2),
            'cap_rate_percent' => round($capRatePercent, 2),
        ];
    }
}
