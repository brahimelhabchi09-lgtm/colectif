<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $cat1 = Category::create(['name' => 'Vêtements']);
        $cat2 = Category::create(['name' => 'Électronique']);
        $cat3 = Category::create(['name' => 'Maison']);

        Product::create(['name' => 'T-shirt', 'description' => 'Un tee-shirt confortable', 'price' => 19.99, 'category_id' => $cat1->id, 'image' => 'https://placehold.co/300x300']);
        Product::create(['name' => 'Jean', 'description' => 'Jean de qualité', 'price' => 49.99, 'category_id' => $cat1->id, 'image' => 'https://placehold.co/300x300']);
        Product::create(['name' => 'Téléphone', 'description' => 'Smartphone ultime', 'price' => 299.99, 'category_id' => $cat2->id, 'image' => 'https://placehold.co/300x300']);
        Product::create(['name' => 'Lampe', 'description' => 'Lampe design', 'price' => 39.99, 'category_id' => $cat3->id, 'image' => 'https://placehold.co/300x300']);
    }
}