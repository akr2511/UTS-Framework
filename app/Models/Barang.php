<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    // Nonaktifkan automatic timestamps
    public $timestamps = false;

    protected $fillable = [
        'nama_barang',
        'kategori',
        'jumlah',
        'harga',
    ];
}
