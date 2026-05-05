<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class victor extends Model
{
    use HasFactory;
    protected $fillable = [
        'gambar',
        'nama',
        'deskripsi',
        'harga',
        'stok',
    ];
}
