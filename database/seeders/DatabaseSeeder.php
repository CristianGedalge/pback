<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $technology = Category::firstOrCreate(['name' => 'Tecnología'], ['description' => 'Accesorios y equipos para tu día a día.']);
        $office = Category::firstOrCreate(['name' => 'Oficina'], ['description' => 'Todo para un espacio de trabajo organizado.']);
        Category::firstOrCreate(['name' => 'Hogar'], ['description' => 'Artículos prácticos para casa.']);
        foreach ([
            ['TEC-001', 'Teclado inalámbrico', $technology->id, 249.90, 24],
            ['TEC-002', 'Mouse ergonómico', $technology->id, 129.00, 8],
            ['OFI-001', 'Cuaderno ejecutivo', $office->id, 45.50, 42],
            ['OFI-002', 'Organizador de escritorio', $office->id, 89.00, 0],
        ] as [$sku, $name, $category, $price, $stock]) {
            Product::firstOrCreate(['sku' => $sku], ['name' => $name, 'category_id' => $category, 'price' => $price, 'stock' => $stock, 'active' => true]);
        }
    }
}
