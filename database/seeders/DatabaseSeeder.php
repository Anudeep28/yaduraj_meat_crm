<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    private array $keys = [
        'stores', 'customers', 'products', 'lots', 'cut_batches', 'deadstocks',
        'manufacturing_batches', 'distributions', 'orders', 'daily_sales',
        'stock_adjustments', 'restock_requests', 'reorder_levels', 'sales_targets',
        'temperature_logs', 'recalls', 'users',
    ];

    public function run(): void
    {
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $permNames = $this->seedPermissions();

        $this->seedRole('admin', $this->flatten($permNames, $this->keys));
        $this->seedRole('plant-manager', $this->flatten($permNames, [
            'products', 'lots', 'cut_batches', 'deadstocks', 'manufacturing_batches', 'distributions',
            'stock_adjustments', 'restock_requests', 'reorder_levels', 'sales_targets', 'recalls',
        ]));
        $this->seedRole('shop-manager', $this->flatten($permNames, [
            'customers', 'orders', 'daily_sales', 'stock_adjustments', 'restock_requests', 'reorder_levels', 'sales_targets', 'temperature_logs',
        ]));
        $this->seedRole('staff', [
            $permNames['orders']['create'] ?? null,
            $permNames['daily_sales']['create'] ?? null,
            $permNames['temperature_logs']['create'] ?? null,
        ]);

        if (User::count() === 0) {
            $user = User::create([
                'name' => env('ADMIN_NAME', 'Administrator'),
                'email' => env('ADMIN_EMAIL', 'admin@example.com'),
                'password' => env('ADMIN_PASSWORD', 'ChangeMeNow!'),
            ]);

            $user->assignRole('admin');

            $this->command->info('Admin user created: '.$user->email);
        }
    }

    private function seedPermissions(): array
    {
        $permNames = [];

        foreach ($this->keys as $key) {
            $permNames[$key] = [];

            foreach (['create', 'edit', 'delete'] as $verb) {
                $name = "{$verb} {$key}";

                Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);

                $permNames[$key][$verb] = $name;
            }
        }

        return $permNames;
    }

    private function seedRole(string $name, array $permissionNames): void
    {
        $role = Role::firstOrCreate(['name' => $name, 'guard_name' => 'web']);

        $role->syncPermissions(array_filter($permissionNames));
    }

    private function flatten(array $permNames, array $keys): array
    {
        $out = [];

        foreach ($keys as $key) {
            foreach ($permNames[$key] ?? [] as $verb => $name) {
                $out[] = $name;
            }
        }

        return $out;
    }
}
