<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'canteen_id',
        'nama_menu',
        'kategori',
        'harga',
        'stok',
        'foto',
        'deskripsi',
    ];

    public function canteen()
    {
        return $this->belongsTo(Canteen::class);
    }
}