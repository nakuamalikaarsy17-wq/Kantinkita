<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'petugas_id',
        'total_harga',
        'lokasi_pengantaran',
        'catatan',
        'status',
        'estimasi_waktu',
    ];

    // Relasi ke User (Mahasiswa Pemesan)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke User (Petugas Pengantar)
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    // Relasi ke Detail Pesanan
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
}