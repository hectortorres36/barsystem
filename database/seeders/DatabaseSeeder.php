<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Table;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin por defecto
        User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@bar.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'active'   => true,
        ]);

        // Mesero de ejemplo
        User::create([
            'name'     => 'Mesero Ejemplo',
            'email'    => 'mesero@bar.com',
            'password' => Hash::make('mesero123'),
            'role'     => 'mesero',
            'active'   => true,
        ]);

        // Categorías base
        $categorias = [
            'entradas'       => Category::create(['name' => 'Entradas',           'type' => 'comida']),
            'platos_fuertes' => Category::create(['name' => 'Platos Fuertes',     'type' => 'comida']),
            'postres'        => Category::create(['name' => 'Postres',            'type' => 'comida']),
            'bocas'          => Category::create(['name' => 'Bocas',              'type' => 'comida']),
            'sin_alcohol'    => Category::create(['name' => 'Bebidas Sin Alcohol','type' => 'bebida']),
            'cervezas'       => Category::create(['name' => 'Cervezas',           'type' => 'bebida']),
            'tragos'         => Category::create(['name' => 'Tragos',             'type' => 'bebida']),
            'licores'        => Category::create(['name' => 'Licores',            'type' => 'bebida']),
        ];

        // --- CERVEZAS ---
        $cervezas = [
            ['name' => 'Pilsener Botella',      'description' => 'Cerveza nacional botella 600ml',   'price' => 2.50,  'stock' => 100],
            ['name' => 'Pilsener Lata',         'description' => 'Cerveza nacional lata 355ml',      'price' => 1.75,  'stock' => 100],
            ['name' => 'Club Verde Botella',    'description' => 'Cerveza Club botella 600ml',       'price' => 2.50,  'stock' => 80],
            ['name' => 'Club Verde Lata',       'description' => 'Cerveza Club lata 355ml',          'price' => 1.75,  'stock' => 80],
            ['name' => 'Corona',                'description' => 'Cerveza importada botella 355ml',  'price' => 3.50,  'stock' => 50],
            ['name' => 'Heineken',              'description' => 'Cerveza importada botella 330ml',  'price' => 3.75,  'stock' => 50],
            ['name' => 'Budweiser',             'description' => 'Cerveza importada lata 355ml',     'price' => 3.00,  'stock' => 50],
            ['name' => 'Stella Artois',         'description' => 'Cerveza importada botella 330ml',  'price' => 4.00,  'stock' => 30],
        ];
        foreach ($cervezas as $item) {
            Product::create(array_merge($item, ['category_id' => $categorias['cervezas']->id, 'available' => true]));
        }

        // --- TRAGOS ---
        $tragos = [
            ['name' => 'Ron con Cola',          'description' => 'Ron nacional con Coca-Cola',       'price' => 4.00,  'stock' => 50],
            ['name' => 'Vodka con Jugo',        'description' => 'Vodka con jugo de naranja',        'price' => 4.50,  'stock' => 50],
            ['name' => 'Whisky en las Rocas',   'description' => 'Whisky con hielo',                 'price' => 6.00,  'stock' => 30],
            ['name' => 'Tequila Shot',          'description' => 'Shot de tequila con sal y limón',  'price' => 3.50,  'stock' => 40],
            ['name' => 'Gin Tonic',             'description' => 'Gin con agua tónica y limón',      'price' => 5.00,  'stock' => 40],
            ['name' => 'Aguardiente Shot',      'description' => 'Shot de aguardiente nacional',     'price' => 2.50,  'stock' => 60],
            ['name' => 'Ron Miel',              'description' => 'Ron con miel y limón caliente',    'price' => 4.00,  'stock' => 30],
            ['name' => 'Cuba Libre',            'description' => 'Ron, cola, limón y hielo',         'price' => 4.50,  'stock' => 50],
        ];
        foreach ($tragos as $item) {
            Product::create(array_merge($item, ['category_id' => $categorias['tragos']->id, 'available' => true]));
        }

        // --- BOCAS (picadas / snacks) ---
        $bocas = [
            ['name' => 'Ceviche de Camarón',    'description' => 'Camarón fresco con limón y cilantro', 'price' => 8.00,  'stock' => 20],
            ['name' => 'Alitas BBQ',            'description' => 'Alitas de pollo en salsa BBQ (6 u)', 'price' => 7.50,  'stock' => 20],
            ['name' => 'Nachos con Queso',      'description' => 'Nachos con salsa de queso y jalapeño','price' => 5.50, 'stock' => 25],
            ['name' => 'Tabla de Embutidos',    'description' => 'Selección de jamón, chorizo y queso','price' => 10.00, 'stock' => 15],
            ['name' => 'Patacones con Hogao',   'description' => 'Patacones fritos con salsa hogao',  'price' => 4.50,  'stock' => 25],
            ['name' => 'Chicharrón Crocante',   'description' => 'Chicharrón frito con limón',        'price' => 5.00,  'stock' => 20],
            ['name' => 'Deditos de Queso',      'description' => 'Palitos de queso empanizados (8 u)', 'price' => 5.00, 'stock' => 25],
            ['name' => 'Mini Hamburguesas',     'description' => 'Tres mini hamburguesas con papas',  'price' => 8.50,  'stock' => 15],
        ];
        foreach ($bocas as $item) {
            Product::create(array_merge($item, ['category_id' => $categorias['bocas']->id, 'available' => true]));
        }

        // --- PLATOS FUERTES ---
        $platos = [
            ['name' => 'Churrasco a la Parrilla', 'description' => 'Churrasco con papas y ensalada',  'price' => 14.00, 'stock' => 15],
            ['name' => 'Pollo a la Plancha',      'description' => 'Pechuga a la plancha con arroz y ensalada', 'price' => 10.00, 'stock' => 15],
            ['name' => 'Trucha Frita',            'description' => 'Trucha entera frita con patacones y ensalada', 'price' => 12.00, 'stock' => 10],
            ['name' => 'Bandeja Paisa',           'description' => 'Frijoles, arroz, chicharrón, chorizo, huevo y aguacate', 'price' => 11.00, 'stock' => 10],
            ['name' => 'Hamburguesa Clásica',     'description' => 'Hamburguesa con papas fritas',    'price' => 8.50,  'stock' => 20],
            ['name' => 'Lomo Saltado',            'description' => 'Lomo con papas, tomate y cebolla','price' => 13.00, 'stock' => 10],
            ['name' => 'Arroz con Camarones',     'description' => 'Arroz mezclado con camarones al ajillo', 'price' => 13.50, 'stock' => 10],
            ['name' => 'Costillas BBQ',           'description' => 'Costillas de cerdo en salsa BBQ con papas', 'price' => 15.00, 'stock' => 8],
        ];
        foreach ($platos as $item) {
            Product::create(array_merge($item, ['category_id' => $categorias['platos_fuertes']->id, 'available' => true]));
        }

        // Mesas iniciales (10 mesas)
        for ($i = 1; $i <= 10; $i++) {
            Table::create([
                'number'   => $i,
                'capacity' => 4,
                'status'   => 'libre',
            ]);
        }
    }
}
