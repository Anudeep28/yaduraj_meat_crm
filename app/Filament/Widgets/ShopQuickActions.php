<?php

namespace App\Filament\Widgets;

use App\Support\StoreScope;
use Filament\Widgets\Widget;

class ShopQuickActions extends Widget
{
    protected static string $view = 'filament.widgets.shop-quick-actions';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 0;

    public static function canView(): bool
    {
        return StoreScope::isLocked();
    }
}
