<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    protected $fillable = [
        'name', 'code', 'address', 'phone', 'manager_name', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function distributionsOut(): HasMany
    {
        return $this->hasMany(Distribution::class, 'from_store_id');
    }

    public function distributionsIn(): HasMany
    {
        return $this->hasMany(Distribution::class, 'to_store_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Actual shops (excludes the plant/warehouse record).
     */
    public function scopeShops($query)
    {
        return $query->where('code', '!=', 'PLANT');
    }

    /**
     * The company's own processing plant / warehouse record.
     */
    public static function plant(): ?self
    {
        return static::query()->where('code', 'PLANT')->first();
    }

    public static function plantName(): string
    {
        return static::plant()?->name ?? 'Company Plant';
    }

    public function managers(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function dailySales(): HasMany
    {
        return $this->hasMany(DailySale::class);
    }
}
