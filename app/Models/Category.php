<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Mendaftarkan kolom name agar boleh diisi (mass assignment)
    protected $fillable = ['name'];

    /**
     * Relasi ke Model Product
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}