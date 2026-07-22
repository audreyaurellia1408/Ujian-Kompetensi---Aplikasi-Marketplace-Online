<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Mendaftarkan kolom-kolom produk yang boleh diisi
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'image',
    ];

    /**
     * Relasi ke Model Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}