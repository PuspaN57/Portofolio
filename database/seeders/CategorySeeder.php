<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $names = ['3D', 'Animasi', 'Ilustrasi & Desain Grafis', 'UI/UX', 'Web', 'Mobile'];

        foreach ($names as $order => $name) {
            Category::firstOrCreate(
                ['slug' => str($name)->slug()->toString()],
                ['name' => $name, 'type' => 'portfolio', 'display_order' => $order + 1, 'is_active' => true],
            );
        }
    }
}
