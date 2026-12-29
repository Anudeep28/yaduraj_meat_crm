<?php

namespace App\Support;

use Filament\Support\RawJs;

/**
 * Thin PHP bridge to the Chart.js theme helpers in
 * resources/views/filament/partials/chart-enhancements.blade.php.
 *
 * The raw JS expressions are deliberately double-quote free because Filament
 * injects them into an Alpine x-data attribute.
 */
final class ChartTheme
{
    public const PAPER = '#fffdf8';

    public const DANGER = '#c0392b';

    public const PALETTE = ['#7a1e2b', '#c9963c', '#2f7d5b', '#6d4c3d', '#c0392b', '#386694'];

    public static function currencyLine(bool $legend = false): RawJs
    {
        return RawJs::make('window.emspChartOptions.currencyLine('.($legend ? 'true' : 'false').')');
    }

    public static function currencyBar(): RawJs
    {
        return RawJs::make('window.emspChartOptions.currencyBar()');
    }

    public static function stackedCurrencyBar(): RawJs
    {
        return RawJs::make('window.emspChartOptions.stackedCurrencyBar()');
    }

    public static function currencyDoughnut(): RawJs
    {
        return RawJs::make('window.emspChartOptions.currencyDoughnut()');
    }

    public static function stockHealthDoughnut(): RawJs
    {
        return RawJs::make('window.emspChartOptions.stockHealthDoughnut()');
    }

    public static function temperatureLine(float $safeMin, float $safeMax): RawJs
    {
        return RawJs::make(sprintf(
            'window.emspChartOptions.temperatureLine(%s, %s)',
            number_format($safeMin, 2, '.', ''),
            number_format($safeMax, 2, '.', ''),
        ));
    }
}
