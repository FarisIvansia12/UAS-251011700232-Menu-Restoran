<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(['username' => 'admin'], [
            'password' => Hash::make('password'),
        ]);

        $menus = [
            ['nama_menu' => 'Nasi Goreng Kampung', 'kategori' => 'Makanan', 'harga' => 28000, 'deskripsi' => 'Nasi goreng dengan bumbu rempah, telur, ayam suwir, dan kerupuk.'],
            ['nama_menu' => 'Ayam Bakar Madu', 'kategori' => 'Makanan', 'harga' => 35000, 'deskripsi' => 'Ayam bakar berbumbu madu, disajikan dengan nasi dan sambal.'],
            ['nama_menu' => 'Mie Goreng Spesial', 'kategori' => 'Makanan', 'harga' => 30000, 'deskripsi' => 'Mie goreng dengan sayuran segar, telur, dan pilihan topping.'],
            ['nama_menu' => 'Es Teh Lemon', 'kategori' => 'Minuman', 'harga' => 12000, 'deskripsi' => 'Teh pilihan dengan lemon segar dan es.'],
            ['nama_menu' => 'Kopi Susu Gula Aren', 'kategori' => 'Minuman', 'harga' => 18000, 'deskripsi' => 'Espresso, susu segar, dan manis alami gula aren.'],
            ['nama_menu' => 'Puding Cokelat', 'kategori' => 'Dessert', 'harga' => 16000, 'deskripsi' => 'Puding cokelat lembut dengan saus vanila.'],
            ['nama_menu' => 'Pisang Goreng Keju', 'kategori' => 'Dessert', 'harga' => 20000, 'deskripsi' => 'Pisang goreng renyah dengan taburan keju dan susu.'],
        ];

        foreach ($menus as $menu) {
            Menu::updateOrCreate(['nama_menu' => $menu['nama_menu']], $menu);
        }
    }
}
