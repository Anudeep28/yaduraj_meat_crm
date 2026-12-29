<?php

namespace App\Support;

use App\Models\DailySale;
use Carbon\Carbon;
use Carbon\CarbonInterface;

final class DailySalesSeries
{
    /**
     * Daily sales value, zero-filled for every day in the range.
     *
     * @return array<string, float>  Label (e.g. "23 Dec") => rounded sales total.
     */
    public static function totals(?int $storeId, CarbonInterface $from, CarbonInterface $to): array
    {
        $start = Carbon::parse($from->toDateString());
        $end = Carbon::parse($to->toDateString());

        $query = DailySale::query()
            ->whereDate('sale_date', '>=', $start->toDateString())
            ->whereDate('sale_date', '<=', $end->toDateString())
            ->selectRaw('sale_date, SUM(amount) as total')
            ->groupBy('sale_date');

        if ($storeId !== null) {
            $query->where('store_id', $storeId);
        }

        $sums = $query
            ->pluck('total', 'sale_date')
            ->mapWithKeys(fn ($total, $date) => [substr((string) $date, 0, 10) => (float) $total]);

        $series = [];

        for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
            $series[$day->format('d M')] = round((float) ($sums[$day->toDateString()] ?? 0), 2);
        }

        return $series;
    }
}
