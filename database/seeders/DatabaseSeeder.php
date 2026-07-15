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
        // ── USUARIOS ────────────────────────────────────────────────
        User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@bar.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'active'   => true,
        ]);

        User::create([
            'name'     => 'Mesero Ejemplo',
            'email'    => 'mesero@bar.com',
            'password' => Hash::make('mesero123'),
            'role'     => 'mesero',
            'active'   => true,
        ]);

        // ── CATEGORÍAS ──────────────────────────────────────────────
        $c = [
            'entradas'      => Category::create(['name' => 'Entradas',             'type' => 'comida']),
            'pizzas'        => Category::create(['name' => 'Pizzas',               'type' => 'comida']),
            'bocas'         => Category::create(['name' => 'Bocas',                'type' => 'comida']),
            'compartir'     => Category::create(['name' => 'Para Compartir',       'type' => 'comida']),
            'platos'        => Category::create(['name' => 'Platos Fuertes',       'type' => 'comida']),
            'extras'        => Category::create(['name' => 'Extras',               'type' => 'comida']),
            'cerv_nac'      => Category::create(['name' => 'Cervezas Nacionales',  'type' => 'bebida']),
            'cerv_ext'      => Category::create(['name' => 'Cervezas Extranjeras', 'type' => 'bebida']),
            'tragos'        => Category::create(['name' => 'Tragos',               'type' => 'bebida']),
            'shots'         => Category::create(['name' => 'Shots',                'type' => 'bebida']),
            'licores'       => Category::create(['name' => 'Licores',              'type' => 'bebida']),
            'vinos'         => Category::create(['name' => 'Botellas de Vino',     'type' => 'bebida']),
            'otras_bebidas' => Category::create(['name' => 'Otras Bebidas',        'type' => 'bebida']),
        ];

        // ── HELPER ──────────────────────────────────────────────────
        $add = fn(array $items, Category $cat) => collect($items)->each(
            fn($item) => Product::create([
                'name'        => $item['name'],
                'description' => $item['desc'] ?? '',
                'price'       => $item['price'],
                'stock'       => 99,
                'available'   => true,
                'category_id' => $cat->id,
            ])
        );

        // ── 🥣 ENTRADAS ─────────────────────────────────────────────
        $add([
            ['name' => 'Sopa de tortilla',      'price' => 2.75],
            ['name' => 'Chifrijo',              'price' => 3.50],
            ['name' => 'Chicharrón al pesto',   'price' => 3.50],
            ['name' => 'Papas fries',           'price' => 3.50],
            ['name' => 'Tostadas de frijoles',  'price' => 3.50],
            ['name' => 'Papas chili con carne', 'price' => 4.00],
            ['name' => 'Tostadas de guacamole', 'price' => 4.00],
            ['name' => 'Orden de pan con ajo',  'price' => 4.00],
            ['name' => 'Nachos Roof Garden',    'price' => 4.50],
            ['name' => 'Pinchos Garden',        'price' => 6.50],
        ], $c['entradas']);

        // ── 🍕 PIZZAS ────────────────────────────────────────────────
        $add([
            ['name' => 'Pizza Gourmet 10"', 'price' =>  7.00],
            ['name' => 'Pizza Gourmet 12"', 'price' => 13.00],
        ], $c['pizzas']);

        // ── 🌮 BOCAS ─────────────────────────────────────────────────
        $add([
            ['name' => 'Taco de res',          'price' => 1.75],
            ['name' => 'Taco de cerdo',        'price' => 1.75],
            ['name' => 'Enrollado',            'price' => 1.75],
            ['name' => 'Chorizo de tuza',      'price' => 1.75],
            ['name' => 'Chorizo',              'price' => 1.75],
            ['name' => 'Gaucamito de lomito',  'price' => 1.75],
            ['name' => 'Pan con ajo',          'price' => 1.75],
            ['name' => 'Jalapeño popper',      'price' => 1.95],
            ['name' => 'Queso frito',          'price' => 1.95],
            ['name' => 'Choripán',             'price' => 1.95],
            ['name' => 'Mini hamburguesa',     'price' => 1.95],
            ['name' => 'Mozzarella sticks',    'price' => 2.00],
            ['name' => 'Chicharrón',           'price' => 2.00],
            ['name' => 'Costilla ahumada',     'price' => 2.00],
            ['name' => 'Hongos al ajillo',     'price' => 2.00],
            ['name' => 'Chuletas',             'price' => 2.00],
            ['name' => 'Alitas',               'price' => 2.00],
            ['name' => 'Costillón',            'price' => 2.00],
            ['name' => 'Anticucho',            'price' => 2.00],
            ['name' => 'Carnitas',             'price' => 2.00],
            ['name' => 'Papas fritas',         'price' => 2.50],
            ['name' => 'Pincho de res',        'price' => 2.50],
        ], $c['bocas']);

        // ── 🍽️ PARA COMPARTIR ────────────────────────────────────────
        $add([
            ['name' => 'Nachos para compartir',      'price' =>  8.00],
            ['name' => 'Plato de bocas variadas',    'price' =>  9.00],
            ['name' => 'Plato full bocas variadas',  'price' => 16.00],
        ], $c['compartir']);

        // ── 🍛 PLATOS FUERTES ────────────────────────────────────────
        $add([
            ['name' => 'Orden de tacos de res/cerdo (4 u)', 'price' =>  6.00],
            ['name' => 'Chunks con papas',                  'price' =>  6.50],
            ['name' => 'Alitas con papas',                  'price' =>  6.50],
            ['name' => 'Palito de res/cerdo con papas',     'price' =>  7.00],
            ['name' => '½ libra de costilla ahumada',       'price' =>  8.00],
            ['name' => '½ libra de chicharrón',             'price' =>  8.00],
            ['name' => 'Costillón full',                    'price' =>  9.00],
            ['name' => 'Carne puyazo con papas',            'price' =>  9.00],
            ['name' => '1 libra de costilla ahumada c/papas','price' => 13.00],
            ['name' => '1 libra de chicharrón con papas',   'price' => 13.00],
        ], $c['platos']);

        // ── ➕ EXTRAS ─────────────────────────────────────────────────
        $add([
            ['name' => 'Orden de chimol',          'price' => 1.00],
            ['name' => 'Orden de tortilla',        'price' => 1.00],
            ['name' => 'Orden de cebolla curtida', 'price' => 1.00],
            ['name' => 'Orden de jalapeños',       'price' => 1.50],
            ['name' => 'Orden de aguacate',        'price' => 1.50],
            ['name' => 'Orden de frijoles',        'price' => 1.50],
            ['name' => 'Orden de limón',           'price' => 1.50],
        ], $c['extras']);

        // ── 🍺 CERVEZAS NACIONALES ───────────────────────────────────
        $add([
            ['name' => 'Regia pequeña',   'price' => 1.65],
            ['name' => 'Pilsener',        'price' => 1.65],
            ['name' => 'Golden',          'price' => 1.65],
            ['name' => 'Golden extra',    'price' => 1.65],
            ['name' => 'Suprema',         'price' => 1.75],
            ['name' => 'Pilsener grande', 'price' => 3.25],
            ['name' => 'Regia grande',    'price' => 3.25],
        ], $c['cerv_nac']);

        // ── 🍻 CERVEZAS EXTRANJERAS ──────────────────────────────────
        $add([
            ['name' => 'Toña',          'price' => 1.65],
            ['name' => 'Corona',        'price' => 2.50],
            ['name' => 'Miller Draft',  'price' => 2.50],
            ['name' => 'Heineken',      'price' => 2.50],
            ['name' => 'Michelob Ultra','price' => 2.50],
            ['name' => 'Stella Artois', 'price' => 2.50],
            ['name' => 'Smirnoff Ice',  'price' => 2.50],
        ], $c['cerv_ext']);

        // ── 🍹 TRAGOS ────────────────────────────────────────────────
        $add([
            ['name' => 'Cimarrona',                                  'price' => 4.00],
            ['name' => 'Michelada tequilera',                        'price' => 4.00],
            ['name' => 'Destornillador',                             'price' => 4.00],
            ['name' => 'Cuba libre',                                 'price' => 4.00],
            ['name' => 'Copa de vino',                               'price' => 4.00],
            ['name' => 'Copa de sangría',                            'price' => 4.00],
            ['name' => 'Cantinito',                                  'price' => 5.00],
            ['name' => 'Jager bomb',                                 'price' => 7.00],
            ['name' => 'Cuartazo',                                   'price' => 3.50],
            ['name' => 'Cebita de hielo',                            'price' => 1.50],
            ['name' => 'Descorte (tequila, ron, vodka y whisky)',    'price' => 7.50],
        ], $c['tragos']);

        // ── 🥃 SHOTS ─────────────────────────────────────────────────
        $add([
            ['name' => 'Shot sencillo (vodka/ron/tequila)', 'price' => 2.00],
            ['name' => 'Shot sencillo Fireball',            'price' => 2.25],
            ['name' => 'Shot sencillo Jagermeister',        'price' => 2.50],
            ['name' => 'Shot doble (vodka/ron)',             'price' => 3.50],
            ['name' => 'Shot doble tequila',                'price' => 3.50],
            ['name' => 'Shot doble Fireball',               'price' => 4.50],
            ['name' => 'Shot doble Jagermeister',           'price' => 5.00],
        ], $c['shots']);

        // ── 🍸 LICORES ───────────────────────────────────────────────
        $add([
            ['name' => 'Botella de vodka', 'price' => 0.00, 'desc' => 'Consultar precio'],
            ['name' => 'Botella de ron',   'price' => 0.00, 'desc' => 'Consultar precio'],
        ], $c['licores']);

        // ── 🍷 BOTELLAS DE VINO ──────────────────────────────────────
        $add([
            ['name' => 'Vino blanco / rosado / tinto', 'price' => 0.00, 'desc' => 'Consultar precio'],
            ['name' => 'Sangría',                      'price' => 0.00, 'desc' => 'Consultar precio'],
        ], $c['vinos']);

        // ── 🥤 OTRAS BEBIDAS ─────────────────────────────────────────
        $add([
            ['name' => 'Sodas',                 'price' => 1.50],
            ['name' => 'Agua mineral simple',   'price' => 1.50],
            ['name' => 'Agua mineral con sabor','price' => 1.50],
            ['name' => 'Botella de agua',       'price' => 1.50],
            ['name' => 'Mix michelada',         'price' => 2.00],
            ['name' => 'Jugo de naranja',       'price' => 2.50],
            ['name' => 'Jugo de arándanos',     'price' => 2.50],
            ['name' => 'Limonada natural',      'price' => 2.50],
            ['name' => 'Michelada preparada',   'price' => 3.50],
        ], $c['otras_bebidas']);

        // ── MESAS ────────────────────────────────────────────────────
        for ($i = 1; $i <= 10; $i++) {
            Table::create(['number' => $i, 'capacity' => 4, 'status' => 'libre']);
        }
    }
}
