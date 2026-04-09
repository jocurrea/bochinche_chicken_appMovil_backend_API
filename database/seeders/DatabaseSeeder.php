<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Limpieza total (Para no duplicar datos si corres esto varias veces)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Product::truncate();
        Category::truncate();
        User::truncate(); // Opcional, si quieres borrar usuarios
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Usuario Admin (Para cuando hagamos el Login más adelante)
        User::factory()->create([
            'name' => 'Jose Admin',
            'email' => 'admin@jndev.com',
            'password' => bcrypt('password'), // La clave será "password"
        ]);

        // 3. Categorías del Restaurante
        $catComida = Category::create([
            'name' => 'Comida Rápida',
            'slug' => 'fast-food',
            'description' => 'El sabor callejero que te gusta'
        ]);

        $catBebida = Category::create([
            'name' => 'Bebidas',
            'slug' => 'drinks',
            'description' => 'Refrescante y frío'
        ]);

        // 4. EL MENÚ (Con fotos y specs en JSON)

        // Hamburguesa
        Product::create([
            'category_id' => $catComida->id,
            'name' => 'Hamburguesa Doble Carne',
            'description' => 'Doble carne 150g al grill, queso cheddar fundido, tocineta crujiente y vegetales.',
            'price' => 8.50,
            'stock' => 50,
            'image_url' => 'hamburguesa.jpg', // <--- IMPORTANTE: Este nombre debe coincidir con tu archivo
            'specs' => [
                'termino' => 'Bien cocido',
                'salsas' => ['Ajo', 'Maíz', 'Ketchup'],
                'extras' => 'Huevo frito'
            ]
        ]);

        // Perro Caliente
        Product::create([
            'category_id' => $catComida->id,
            'name' => 'Perro Caliente Especial',
            'description' => 'Salchicha polaca, repollo, papitas, queso pecorino y full salsa de la casa.',
            'price' => 3.00,
            'stock' => 100,
            'image_url' => 'perro.jpg',
            'specs' => [
                'tipo' => 'Con todo',
                'picante' => 'No',
                'cebolla' => 'Si'
            ]
        ]);

        // Salchipapa
        Product::create([
            'category_id' => $catComida->id,
            'name' => 'Salchipapa Mix Familiar',
            'description' => 'Cama gigante de papas fritas con trozos de salchicha, chorizo, queso y salsa rosada.',
            'price' => 6.50,
            'stock' => 30,
            'image_url' => 'salchipapa.jpg',
            'specs' => [
                'tamaño' => 'Familiar (2 personas)',
                'queso' => 'Mozzarella derretido'
            ]
        ]);

        // Papas Fritas Solas
        Product::create([
            'category_id' => $catComida->id,
            'name' => 'Ración de Papas Fritas',
            'description' => 'Papas crujientes con sal y punto de orégano.',
            'price' => 2.00,
            'stock' => 50,
            'image_url' => 'papas.jpg',
            'specs' => [
                'tamaño' => 'Normal',
                'salsa' => 'Ketchup aparte'
            ]
        ]);

        // Refresco
        Product::create([
            'category_id' => $catBebida->id,
            'name' => 'Refresco 1.5L',
            'description' => 'Bebida gaseosa refrescante para compartir.',
            'price' => 2.50,
            'stock' => 200,
            'image_url' => 'refresco.jpg',
            'specs' => [
                'sabor' => 'Coca-Cola',
                'frio' => 'Sí'
            ]
        ]);
    }
}