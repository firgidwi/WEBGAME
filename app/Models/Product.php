<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Daftarkan nama kolom database yang boleh diisi
   protected $fillable = [
    'name', 
    'description', 
    'price', 
    'stock', 
    'genre', 
    'developer', 
    'publisher', 
    'release_date', 
    'review_status', 
    'os_windows', 
    'os_mac',
    'image'
];
}