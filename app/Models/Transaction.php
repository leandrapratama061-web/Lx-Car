<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Kolom yang diizinkan untuk diisi secara massal
    protected $fillable = [
        'user_id',
        'car_id',
        'amount', // Kolom kunci agar laporan penjualan tercatat
        'invoice_code',
        'payment_proof',
        'status',
    ];

    /**
     * Relasi ke model User (Pembeli)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke model Car (Unit Mobil)
     */
    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
