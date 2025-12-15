<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // -------------------------
        // Insert Categories
        // -------------------------
        $categories = [
            ['name' => 'Watches',       'text' => 'Alice Example text', 'img' => 'product15.jpeg'],
            ['name' => 'Electronics',   'text' => 'Alice Example text', 'img' => 'product4.jpeg'],
            ['name' => 'Shoes',       'text' => 'Alice Example text', 'img' => 'product17.jpeg'],
            ['name' => 'Bags',         'text' => 'Alice Example text', 'img' => 'product1.jpeg'],
        ];

        DB::table('categories')->insert($categories);


        // -------------------------
        // Insert Users
        // -------------------------
        $users = [
            [
                'name' => 'omar',
                'email' => 'or455510@gmail.com',
                'password' => Hash::make('12345678'),
            ],
            [
                'name' => 'omar2',
                'email' => 'or4555100@gmail.com',
                'password' => Hash::make('12345678'),
            ],
        ];

        DB::table('users')->insert($users);


        // -------------------------
        // Insert Products for each category
        // -------------------------

        // ساعات – category_id = 1
        for ($i = 1; $i <= 3; $i++) {
            DB::table('products')->insert([
                'name'        => 'Watches ' . $i,
                'quntity'     => rand(1, 6),
                'text'        => 'This is a description for product ' . $i,
                'price'       => rand(50, 500),
                'category_id' => 1,
                'img'         => 'saa' . $i . '.jpeg',
            ]);
        }

        // الكترونيات – category_id = 2
        for ($i = 1; $i <= 6; $i++) {
            DB::table('products')->insert([
                'name'        => 'Electronics ' . $i,
                'quntity'     => rand(1, 6),
                'text'        => 'This is a description for product ' . $i,
                'price'       => rand(50, 500),
                'category_id' => 2,
                'img'         => 'el' . $i . '.jpeg',
            ]);
        }

        // احذية – category_id = 3
        for ($i = 1; $i <= 6; $i++) {
            DB::table('products')->insert([
                'name'        => 'Shoes ' . $i,
                'quntity'     => rand(1, 6),
                'text'        => 'This is a description for product ' . $i,
                'price'       => rand(50, 500),
                'category_id' => 3,
                'img'         => 'sh' . $i . '.jpeg',
            ]);
        }

        // شنط – category_id = 4
        for ($i = 1; $i <= 2; $i++) {
            DB::table('products')->insert([
                'name'        => 'Bags ' . $i,
                'quntity'     => rand(1, 6),
                'text'        => 'This is a description for product ' . $i,
                'price'       => rand(50, 500),
                'category_id' => 4,
                'img'         => 'bg' . $i . '.jpeg',
            ]);
        }
    }
}
