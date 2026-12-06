<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/** Demo data: php artisan db:seed --class=AdminSeeder  (change the admin password before deploying). */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@saigonroast.test']);
        $admin->name = 'Administrator';
        $admin->password = Hash::make('password');
        $admin->role = 'admin';
        $admin->save();

        $cats = [];
        foreach (['Whole bean coffee', 'Ground coffee', 'Brewing gear'] as $name) {
            $cats[$name] = Category::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }

        foreach ([
            ['Buon Ma Thuot Robusta 500g', 'Whole bean coffee', 185000, 'dark', 'Buon Ma Thuot', 500, 40],
            ['Cau Dat Arabica 250g', 'Whole bean coffee', 165000, 'light', 'Da Lat', 250, 25],
            ['Saigon Blend 500g', 'Ground coffee', 150000, 'medium', 'Central Highlands', 500, 4],
            ['Aluminium phin filter, size 8', 'Brewing gear', 45000, null, null, null, 60],
        ] as [$name, $cat, $price, $roast, $origin, $weight, $stock]) {
            Product::firstOrCreate(['slug' => Str::slug($name)], [
                'category_id' => $cats[$cat]->id, 'name' => $name, 'price' => $price, 'stock' => $stock,
                'roast_level' => $roast, 'origin' => $origin, 'weight_grams' => $weight, 'is_active' => true,
            ]);
        }

        Coupon::firstOrCreate(['code' => 'WELCOME10'], [
            'type' => 'percent', 'value' => 10, 'min_subtotal' => 100000, 'is_active' => true,
        ]);
    }
}
