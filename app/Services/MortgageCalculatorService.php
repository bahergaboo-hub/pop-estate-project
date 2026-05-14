<?php

namespace App\Services;

class MortgageCalculatorService
{
    /**
     * @return array{
     *     principal: float,
     *     annual_rate: float,
     *     term_months: int,
     *     balloon_payment: float,
     *     monthly_payment: float,
     *     total_payment: float,
     *     total_interest: float,
     *     schedule: array<int, array{month:int,starting_balance:float,scheduled_payment:float,payment:float,interest:float,principal:float,balloon_payment:float,balance:float}>
     * }
     */
    public function calculate(float $principal, float $annualRate, int $termYears, float $balloonPayment = 0.0): array
    {
        $termMonths = max(1, $termYears * 12);
        $monthlyRate = $annualRate / 100 / 12;
        $balloonPayment = max(0.0, min($balloonPayment, $principal));

        if ($monthlyRate === 0.0) {
            $monthlyPayment = ($principal - $balloonPayment) / $termMonths;
        } else {
            $presentValueOfBalloon = $balloonPayment / ((1 + $monthlyRate) ** $termMonths);
            $amortizedPrincipal = $principal - $presentValueOfBalloon;
            $discountFactor = 1 - (1 + $monthlyRate) ** (-$termMonths);
            $monthlyPayment = $amortizedPrincipal * ($monthlyRate / $discountFactor);
        }

        $schedule = [];
        $balance = $principal;

        for ($month = 1; $month <= $termMonths; $month++) {
            $startingBalance = $balance;
            $interest = $startingBalance * $monthlyRate;
            $principalPaid = min(max(0.0, $monthlyPayment - $interest), $startingBalance);
            $balanceAfterScheduledPayment = max(0.0, $startingBalance - $principalPaid);
            $balloonDue = 0.0;

            if ($month === $termMonths && $balloonPayment > 0) {
                $balloonDue = min($balloonPayment, $balanceAfterScheduledPayment);
                $balanceAfterScheduledPayment = max(0.0, $balanceAfterScheduledPayment - $balloonDue);
            }

            $balance = $balanceAfterScheduledPayment;

            $schedule[] = [
                'month' => $month,
                'starting_balance' => round($startingBalance, 2),
                'scheduled_payment' => round($monthlyPayment, 2),
                'payment' => round($monthlyPayment + $balloonDue, 2),
                'interest' => round($interest, 2),
                'principal' => round($principalPaid, 2),
                'balloon_payment' => round($balloonDue, 2),
                'balance' => round($balance, 2),
            ];
        }

        $totalPayment = ($monthlyPayment * $termMonths) + $balloonPayment;
        $totalInterest = $totalPayment - $principal;

        return [
            'principal' => round($principal, 2),
            'annual_rate' => round($annualRate, 3),
            'term_months' => $termMonths,
            'balloon_payment' => round($balloonPayment, 2),
            'monthly_payment' => round($monthlyPayment, 2),
            'total_payment' => round($totalPayment, 2),
            'total_interest' => round($totalInterest, 2),
            'schedule' => $schedule,
        ];
    }
}
