<?php

namespace Database\Seeders;

use App\Models\ProductType;
use Illuminate\Database\Seeder;

class ProductTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = ['Televisor', 'Laptop', 'Zapato'];

        foreach ($types as $name) {
            ProductType::firstOrCreate(['name' => $name]);
        }
    }
}
