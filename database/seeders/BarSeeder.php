<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\RestaurantTable;
use Spatie\Permission\Models\Role;

class BarSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        foreach (['admin', 'manager', 'bartender', 'waiter'] as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Assign admin role to first user if exists
        $user = \App\Models\User::first();
        if ($user) $user->assignRole('admin');

        // Categories
        $categories = [
            ['name' => 'Beer',          'icon' => 'bi-cup'],
            ['name' => 'Spirits',       'icon' => 'bi-droplet'],
            ['name' => 'Wine',          'icon' => 'bi-cup-hot'],
            ['name' => 'Cocktails',     'icon' => 'bi-stars'],
            ['name' => 'Non-Alcoholic', 'icon' => 'bi-cup-straw'],
        ];

        foreach ($categories as $cat) {
            InventoryCategory::firstOrCreate(
                ['name' => $cat['name']],
                ['type' => 'drink', 'icon' => $cat['icon']]
            );
        }

        // Sample items
        $beer = InventoryCategory::where('name', 'Beer')->first();
        $spirits = InventoryCategory::where('name', 'Spirits')->first();
        $nonAlc = InventoryCategory::where('name', 'Non-Alcoholic')->first();

        $items = [
            ['category' => $beer,    'name' => 'Castle Lager',    'price' => 150, 'qty' => 48],
            ['category' => $beer,    'name' => 'Green Cap',       'price' => 150, 'qty' => 36],
            ['category' => $beer,    'name' => 'Carlsberg',       'price' => 200, 'qty' => 24],
            ['category' => $spirits, 'name' => 'Kachasu 200ml',   'price' => 300, 'qty' => 20],
            ['category' => $spirits, 'name' => 'Malawi Gin',      'price' => 500, 'qty' => 15],
            ['category' => $spirits, 'name' => 'Jameson 50ml',    'price' => 800, 'qty' => 10],
            ['category' => $nonAlc,  'name' => 'Coca-Cola',       'price' =>  80, 'qty' => 60],
            ['category' => $nonAlc,  'name' => 'Fanta Orange',    'price' =>  80, 'qty' => 60],
            ['category' => $nonAlc,  'name' => 'Water 500ml',     'price' =>  50, 'qty' => 100],
        ];

        foreach ($items as $item) {
            InventoryItem::firstOrCreate(
                ['name' => $item['name']],
                [
                    'inventory_category_id' => $item['category']->id,
                    'price'           => $item['price'],
                    'quantity_on_hand' => $item['qty'],
                    'track_stock'     => true,
                    'unit'            => 'bottle',
                ]
            );
        }

        // Bar tables
        foreach (range(1, 6) as $n) {
            RestaurantTable::firstOrCreate(
                ['table_number' => 'B' . $n],
                ['section' => 'bar', 'capacity' => 4]
            );
        }
    }
}