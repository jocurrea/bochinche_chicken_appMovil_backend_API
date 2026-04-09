<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class BochincheChickenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiamos productos previos de esta marca para evitar duplicados y sobras de seeders anteriores
        Product::where('specs->brand', 'chicken')->delete();

        // 1. CREAR CATEGORÍAS
        $catCombos   = Category::firstOrCreate(['name' => 'Combos de Alitas'], ['slug' => 'combos-alitas']);
        $catArma     = Category::firstOrCreate(['name' => 'Arma tu Combo'], ['slug' => 'arma-tu-combo']);
        $catMuslos   = Category::firstOrCreate(['name' => 'Muslos o Cuadril'], ['slug' => 'muslos-o-cuadril']);
        $catTender   = Category::firstOrCreate(['name' => 'Tender'], ['slug' => 'tender']);
        $catBBQ      = Category::firstOrCreate(['name' => 'BBQ'], ['slug' => 'bbq']);
        $catPatacon  = Category::firstOrCreate(['name' => 'Patacon'], ['slug' => 'patacon']);
        $catSalchi   = Category::firstOrCreate(['name' => 'Salchipapas'], ['slug' => 'salchipapas']);
        $catBebidas  = Category::firstOrCreate(['name' => 'Bebidas'], ['slug' => 'bebidas']);

        $products = [
            // --- COMBOS ALITAS ---
            ['name' => 'Popular', 'p' => 2.99, 'cat' => $catCombos->id, 'd' => '4 Alitas, papas y ensalada'],
            ['name' => 'Clasico Combo', 'p' => 5.99, 'cat' => $catCombos->id, 'd' => '8 Alitas, papas y ensalada'],
            ['name' => 'Mix', 'p' => 9.50, 'cat' => $catCombos->id, 'd' => '10 Alitas, papas y tequeños'],
            ['name' => 'Sensación', 'p' => 10.50, 'cat' => $catCombos->id, 'd' => '10 Alitas, papas, ensalada, tequeños y refresco 1L'],
            ['name' => 'Especial', 'p' => 13.99, 'cat' => $catCombos->id, 'd' => '14 Alitas, papas, ensalada, tequeños y refresco 1L'],

            // --- MUSLOS O CUADRIL ---
            ['name' => 'Bam Bam', 'p' => 2.99, 'cat' => $catMuslos->id, 'd' => '1 pieza, papas y ensalada'],
            ['name' => 'Junior', 'p' => 5.99, 'cat' => $catMuslos->id, 'd' => '2 piezas, papas y ensalada'],
            ['name' => 'Super', 'p' => 11.50, 'cat' => $catMuslos->id, 'd' => '4 piezas, papas y ensalada'],
            ['name' => 'Familiar', 'p' => 19.50, 'cat' => $catMuslos->id, 'd' => '6 Piezas, Ensalada, Papas, tequeños y refresco 2L'],
            ['name' => 'Extra Family', 'p' => 26.99, 'cat' => $catMuslos->id, 'd' => '10 Piezas, Ensalada, Papas, tequeños y refresco 2L'],

            // --- ARMA TU COMBO ---
            ['name' => 'Alitas', 'p' => 0.99, 'cat' => $catArma->id, 'd' => '1 Ala completa (2 piezas)'],
            ['name' => 'Cuadril', 'p' => 1.80, 'cat' => $catArma->id, 'd' => '1 Cuadril (1 Pieza)'],
            ['name' => 'Muslos', 'p' => 1.50, 'cat' => $catArma->id, 'd' => '1 Muslo (1 Pierna)'],
            ['name' => 'Pechuga', 'p' => 2.50, 'cat' => $catArma->id, 'd' => '1 Milanesa Crispy'],
            ['name' => 'Tenders', 'p' => 0.25, 'cat' => $catArma->id, 'd' => '1 Dedo Tender'],
            ['name' => 'Tequeños', 'p' => 3.50, 'cat' => $catArma->id, 'd' => '10 Piezas de tequeños'],
            ['name' => 'Llevalo', 'p' => 0.20, 'cat' => $catArma->id, 'd' => 'Bandeja para llevar'],
            ['name' => 'RACIONES_TITLE', 'p' => 0, 'cat' => $catArma->id, 'd' => 'Banner', 'h' => true],
            ['name' => 'Papas pequeñas', 'p' => 1.50, 'cat' => $catArma->id, 'd' => 'Crunchy regular'],
            ['name' => 'Papas grandes', 'p' => 2.50, 'cat' => $catArma->id, 'd' => 'Crunchy jumbo'],
            ['name' => 'Ensalada pequeña', 'p' => 0.80, 'cat' => $catArma->id, 'd' => 'Fresca mix'],
            ['name' => 'Ensalada grande', 'p' => 0.99, 'cat' => $catArma->id, 'd' => 'Familiar mix'],
            ['name' => 'Arepitas fritas', 'p' => 0.99, 'cat' => $catArma->id, 'd' => 'Crujientes y ricas'],

            // --- TENDER ---
            ['name' => 'Kids', 'p' => 3.99, 'cat' => $catTender->id, 'd' => '150gr en tiras, papas y ensalada'],
            ['name' => 'VIP', 'p' => 4.99, 'cat' => $catTender->id, 'd' => '200gr en tiras, papas y ensalada'],

            // --- BBQ ---
            ['name' => 'BBQ', 'p' => 8.50, 'cat' => $catBBQ->id, 'd' => '12 alitas BBQ con papas'],

            // --- PATACON ---
            ['name' => 'Bochinplus', 'p' => 4.99, 'cat' => $catPatacon->id, 'd' => 'Pollo Crispy, jamón, queso y papas'],

            // --- SALCHIPAPAS ---
            ['name' => 'Clasico', 'p' => 3.50, 'cat' => $catSalchi->id, 'd' => 'Salchicha, papas, maíz y queso'],
            ['name' => 'Bochinchero', 'p' => 4.99, 'cat' => $catSalchi->id, 'd' => 'Salchicha y tender de pollo'],

            // --- BEBIDAS (LISTA COMPLETA NUEVA) ---
            // Empresas Polar
            ['name' => 'Minalba', 'p' => 1.20, 'cat' => $catBebidas->id, 'd' => 'Empresas Polar'],
            ['name' => 'Malta', 'p' => 0.80, 'cat' => $catBebidas->id, 'd' => 'Empresas Polar'],
            ['name' => 'Yukeri', 'p' => 1.50, 'cat' => $catBebidas->id, 'd' => 'Empresas Polar'],
            ['name' => 'Lipton', 'p' => 2.50, 'cat' => $catBebidas->id, 'd' => 'Empresas Polar'],
            ['name' => 'Gatorade', 'p' => 2.50, 'cat' => $catBebidas->id, 'd' => 'Empresas Polar'],
            ['name' => 'Refresco de botella', 'p' => 0.99, 'cat' => $catBebidas->id, 'd' => 'Empresas Polar'],
            ['name' => 'Refresco de 1L', 'p' => 1.80, 'cat' => $catBebidas->id, 'd' => 'Empresas Polar'],
            ['name' => 'Refresco de 2L', 'p' => 2.99, 'cat' => $catBebidas->id, 'd' => 'Empresas Polar'],
            ['name' => 'Jugos Naturales', 'p' => 1.50, 'cat' => $catBebidas->id, 'd' => 'Bochinche Natural'],
            ['name' => 'Aguas saborizadas', 'p' => 0.99, 'cat' => $catBebidas->id, 'd' => 'Frescas'],

            // Glup!
            ['name' => 'Agua Glup!', 'p' => 0.99, 'cat' => $catBebidas->id, 'd' => 'Glup!'],
            ['name' => 'Refresco Glup! 400ML', 'p' => 0.80, 'cat' => $catBebidas->id, 'd' => 'Glup!'],
            ['name' => 'Refresco Glup! 1L', 'p' => 1.50, 'cat' => $catBebidas->id, 'd' => 'Glup!'],
            ['name' => 'Refresco Glup! 2L', 'p' => 2.50, 'cat' => $catBebidas->id, 'd' => 'Glup!'],
            ['name' => 'Tenta Té 1/2L', 'p' => 1.99, 'cat' => $catBebidas->id, 'd' => 'Glup! Tenta Té'],
            ['name' => 'Tenta Té 1L', 'p' => 3.50, 'cat' => $catBebidas->id, 'd' => 'Glup! Tenta Té'],

            // Coca-Cola
            ['name' => 'Agua Nevada', 'p' => 0.99, 'cat' => $catBebidas->id, 'd' => 'The Coca-Cola Company'],
            ['name' => 'Chinotto 1L', 'p' => 1.50, 'cat' => $catBebidas->id, 'd' => 'The Coca-Cola Company'],
            ['name' => 'Chinotto 2L', 'p' => 2.50, 'cat' => $catBebidas->id, 'd' => 'The Coca-Cola Company'],
            ['name' => 'Coca Cola 355ML', 'p' => 0.90, 'cat' => $catBebidas->id, 'd' => 'The Coca-Cola Company'],
            ['name' => 'Coca Cola 1L', 'p' => 1.50, 'cat' => $catBebidas->id, 'd' => 'The Coca-Cola Company'],
            ['name' => 'Coca Cola 2L', 'p' => 2.50, 'cat' => $catBebidas->id, 'd' => 'The Coca-Cola Company'],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(
                ['name' => $p['name']], 
                [
                    'category_id' => $p['cat'],
                    'price'       => $p['p'],
                    'description' => $p['d'],
                    'stock'       => 100,
                    'is_active'   => true,
                    'specs'       => [
                        'brand'     => 'chicken', 
                        'label'     => 'bochinche',
                        'is_header' => ($p['h'] ?? false)
                    ],
                    'image_url'   => ($p['h'] ?? false) 
                        ? null 
                        : 'https://images.unsplash.com/photo-1562967914-608f82629710?q=80&w=400&h=400&auto=format&fit=crop'
                ]
            );
        }
    }
}
