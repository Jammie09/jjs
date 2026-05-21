<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\Customer;
use Spatie\Permission\Models\Role;

class BarSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        foreach (['admin', 'manager', 'bartender', 'waiter'] as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        $user = \App\Models\User::first();
        if ($user) $user->assignRole('admin');

        // Categories
        $cats = [
            ['name' => 'Beer',          'icon' => 'bi-cup'],
            ['name' => 'Spirits',       'icon' => 'bi-droplet'],
            ['name' => 'Wine',          'icon' => 'bi-cup-hot'],
            ['name' => 'Cocktails',     'icon' => 'bi-stars'],
            ['name' => 'Non-Alcoholic', 'icon' => 'bi-cup-straw'],
        ];

        foreach ($cats as $cat) {
            InventoryCategory::firstOrCreate(
                ['name' => $cat['name']],
                ['type' => 'drink', 'icon' => $cat['icon']]
            );
        }

        $beer    = InventoryCategory::where('name', 'Beer')->first();
        $spirits = InventoryCategory::where('name', 'Spirits')->first();
        $nonAlc  = InventoryCategory::where('name', 'Non-Alcoholic')->first();

        $items = [
            [$beer,    'Castle Lager',  150, 48],
            [$beer,    'Green Cap',     150, 36],
            [$beer,    'Carlsberg',     200, 24],
            [$spirits, 'Kachasu 200ml', 300, 20],
            [$spirits, 'Malawi Gin',    500, 15],
            [$spirits, 'Jameson 50ml',  800, 10],
            [$nonAlc,  'Coca-Cola',      80, 60],
            [$nonAlc,  'Fanta Orange',   80, 60],
            [$nonAlc,  'Water 500ml',    50, 100],
        ];

        foreach ($items as [$cat, $name, $price, $qty]) {
            InventoryItem::firstOrCreate(
                ['name' => $name],
                [
                    'inventory_category_id' => $cat->id,
                    'price'                 => $price,
                    'quantity_on_hand'      => $qty,
                    'track_stock'           => true,
                    'unit'                  => 'bottle',
                ]
            );
        }

        // Sample customers
        $customers = [
            ['name' => 'Walk-in Customer', 'phone' => null],
            ['name' => 'John Banda',       'phone' => '0881234567'],
            ['name' => 'Mary Phiri',       'phone' => '0991234567'],
        ];

        foreach ($customers as $c) {
            Customer::firstOrCreate(['name' => $c['name']], $c);
        }
    }
}