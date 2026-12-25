<?php

namespace App\Filament\Concerns;

trait HasPermissionAccess
{
    /**
     * Every resource using this trait declares its own:
     *   protected static ?string $permissionKey = null;
     * When the key is null, write access is open to any authenticated user.
     */

    /**
     * Roles allowed to see this resource (navigation + access).
     * Admin always has access; override this per resource to narrow access.
     */
    protected static function viewRoles(): array
    {
        return ['admin', 'plant-manager', 'shop-manager', 'staff'];
    }

    public static function canViewAny(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasAnyRole(static::viewRoles());
    }

    public static function canCreate(): bool
    {
        return static::allows('create');
    }

    public static function canEdit($record): bool
    {
        return static::allows('edit');
    }

    public static function canDelete($record): bool
    {
        return static::allows('delete');
    }

    public static function canView($record): bool
    {
        return true;
    }

    protected static function allows(string $verb): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        if ($user->hasRole('admin')) {
            return true;
        }

        $key = static::$permissionKey;

        if (! $key) {
            return true;
        }

        return $user->can("{$verb} {$key}");
    }
}
