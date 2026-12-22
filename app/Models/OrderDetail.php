<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'menu_id',
        'jumlah',
        'subtotal',
    ];

    // Relasi ke Model Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi ke Model Menu
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}