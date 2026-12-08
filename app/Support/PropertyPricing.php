<?php

namespace App\Support;

use App\Models\Property;
use App\Models\PropertyMonthlyRate;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class PropertyPricing
{
    public const COUPLE_GUESTS = 2;

    public static function monthlyRates(Property $property): Collection
    {
        $rates = $property->relationLoaded('monthlyRates')
            ? $property->monthlyRates
            : $property->monthlyRates()->get();

        return $rates->keyBy(fn (PropertyMonthlyRate $rate) => (int) $rate->month);
    }

    private static function resolveMonthlyBase(?PropertyMonthlyRate $rate, Property $property): float
    {
        return (float) ($rate?->rental_value_couple ?: $property->rental_value_couple ?: 0);
    }

    public static function baseNightlyRate(Property $property, int $guests = 1): float
    {
        return self::resolveMonthlyBase(null, $property);
    }

    public static function monthlyBaseRate(Property $property, Carbon $date, int $guests = 1, ?Collection $monthlyRates = null): float
    {
        $monthlyRates ??= self::monthlyRates($property);
        $rate = $monthlyRates->get((int) $date->month);

        return self::resolveMonthlyBase($rate, $property);
    }

    public static function startingNightlyRate(Property $property, int $guests = 1): float
    {
        $rates = self::monthlyRates($property);

        if ($rates->isEmpty()) {
            return self::baseNightlyRate($property, $guests);
        }

        $values = $rates
            ->map(fn (PropertyMonthlyRate $rate) => self::resolveMonthlyBase($rate, $property))
            ->filter(fn ($value) => $value > 0);

        $default = self::baseNightlyRate($property, $guests);

        if ($default > 0) {
            $values->push($default);
        }

        return $values->isNotEmpty() ? (float) $values->min() : 0.0;
    }

    public static function extraGuests(Property $property, int $guests): int
    {
        return max(0, $guests - self::COUPLE_GUESTS);
    }

    private static function resolveMonthlyExtra(?PropertyMonthlyRate $rate, Property $property): float
    {
        return (float) ($rate?->value_aditional ?: $property->value_aditional ?: 0);
    }

    public static function monthlyExtraRate(Property $property, Carbon $date, ?Collection $monthlyRates = null): float
    {
        $monthlyRates ??= self::monthlyRates($property);
        $rate = $monthlyRates->get((int) $date->month);

        return self::resolveMonthlyExtra($rate, $property);
    }

    public static function seasonalRate(Property $property, Carbon $date, ?Collection $seasons = null): ?float
    {
        $seasons ??= $property->seasons()
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->get();

        $season = $seasons->first(fn ($season) => $date->betweenIncluded(
            Carbon::parse($season->start_date)->startOfDay(),
            Carbon::parse($season->end_date)->endOfDay()
        ));

        return $season ? (float) $season->price_per_day : null;
    }

    public static function nightlyRate(Property $property, $date, int $guests = 1, ?Collection $seasons = null): float
    {
        $date = $date instanceof Carbon ? $date->copy() : Carbon::parse($date);

        return self::seasonalRate($property, $date, $seasons)
            ?? self::monthlyBaseRate($property, $date, $guests);
    }

    public static function quote(Property $property, $checkIn, $checkOut, int $guests = 1): array
    {
        $checkIn = Carbon::parse($checkIn);
        $checkOut = Carbon::parse($checkOut);
        $guests = max(1, $guests);

        $nights = (int) $checkIn->diffInDays($checkOut);

        if ($nights <= 0) {
            return [];
        }

        $seasons = $property->seasons()
            ->where('start_date', '<=', $checkOut->toDateString())
            ->where('end_date', '>=', $checkIn->toDateString())
            ->get();

        $monthlyRates = self::monthlyRates($property);

        $dailyTotal = 0.0;
        $extraRateTotal = 0.0;
        $seasonApplied = false;
        $seasonNights = 0;
        $baseNights = 0;
        $current = $checkIn->copy();

        while ($current->lt($checkOut)) {
            $seasonalRate = self::seasonalRate($property, $current, $seasons);

            if ($seasonalRate !== null) {
                $seasonApplied = true;
                $seasonNights++;
                $dailyTotal += $seasonalRate;
            } else {
                $baseNights++;
                $dailyTotal += self::monthlyBaseRate($property, $current, $guests, $monthlyRates);
            }

            $extraRateTotal += self::monthlyExtraRate($property, $current, $monthlyRates);

            $current->addDay();
        }

        $extraGuests = self::extraGuests($property, $guests);
        $extraTotal = $extraGuests * $extraRateTotal;
        $cleaningFee = (float) ($property->cleaning_fee ?? 0);
        $iptuFee = (float) ($property->iptu_fee ?? 0);

        return [
            'nights' => $nights,
            'daily_total' => $dailyTotal,
            'extra_guests' => $extraGuests,
            'extra_total' => $extraTotal,
            'cleaning_fee' => $cleaningFee,
            'iptu_fee' => $iptuFee,
            'total_value' => $dailyTotal + $extraTotal + $cleaningFee + $iptuFee,
            'season_applied' => $seasonApplied,
            'season_nights' => $seasonNights,
            'base_nights' => $baseNights,
        ];
    }
}
