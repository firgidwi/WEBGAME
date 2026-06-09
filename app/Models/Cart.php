<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    // Tambahkan baris ini supaya Laravel bisa melakukan mass-assignment
    protected $fillable = ['user_id', 'product_id', 'quantity', 'status'];

    // Relasi ke Produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}