<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;

class StoreScope
{
    /**
     * A user is "store-locked" when they belong to a shop (users.store_id)
     * and are not an admin / plant manager. Store-locked users only see
     * records for their assigned shop.
     */
    public static function isLocked(): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->store_id !== null
            && ! $user->hasAnyRole(['admin', 'plant-manager']);
    }

    public static function lockedStoreId(): ?int
    {
        return self::isLocked() ? (int) auth()->user()->store_id : null;
    }

    public static function apply(Builder $query): Builder
    {
        if ($id = self::lockedStoreId()) {
            $query->where('store_id', $id);
        }

        return $query;
    }
}
