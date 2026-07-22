<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Mendaftarkan kolom-kolom pesanan yang boleh diisi
    protected $fillable = [
        'product_id',
        'buyer_name',
        'buyer_phone',
        'qty',
        'total_price',
    ];

    /**
     * Relasi ke Model Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}