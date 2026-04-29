<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        \App\Models\Category::factory()->hasTranslations(1)->count(10)->create();
        \App\Models\Brand::factory()->count(10)->create();
        \App\Models\ExtraGroup::factory()->hasTranslation(1)->hasExtraValues(3)->count(5)->create();
        \App\Models\User::factory()->has(
            \App\Models\Shop::factory()->hasTranslation(1)->has(
                \App\Models\Product::factory()->hasTranslation(1)->count(rand(10,30))
            )->count(1)
        )->count(20)->create();
        \App\Models\Order::factory()->has(\App\Models\OrderDetail::factory()->hasProducts(2)->count(3))->count(10)->create();
    }
}
