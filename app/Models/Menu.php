<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $primaryKey = 'id_menu';

    protected $fillable = [
        'gambar',
        'nama_menu',
        'kategori',
        'harga',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }

    public function photoUrl(): string
    {
        if ($this->gambar) {
            return route('menu.image', ['path' => $this->gambar]);
        }

        $photosByName = [
            'Nasi Goreng Kampung' => 'nasi-goreng.jpg',
            'Ayam Bakar Madu' => 'ayam-bakar.jpg',
            'Mie Goreng Spesial' => 'mie-goreng-jawa.jpg',
            'Es Teh Lemon' => 'es-teh-lemon.jpg',
            'Kopi Susu Gula Aren' => 'kopi-susu.jpg',
            'Puding Cokelat' => 'puding-cokelat.jpg',
            'Pisang Goreng Keju' => 'pisang-goreng.jpg',
        ];

        $photo = $photosByName[$this->nama_menu] ?? match ($this->kategori) {
            'Minuman' => 'es-teh-lemon.jpg',
            'Dessert' => 'dessert.jpg',
            default => 'nasi-goreng.jpg',
        };

        return asset('images/food/'.$photo);
    }
}
