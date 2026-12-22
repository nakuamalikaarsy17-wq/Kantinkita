<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Canteen extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kantin',
        'lokasi',
        'deskripsi',
    ];

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}
