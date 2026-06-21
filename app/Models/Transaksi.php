<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'transaksis';

    // Kolom yang boleh diisi lewat mass assignment
    protected $fillable = [
        'judul',
        'jumlah',
        'type',
    ];
}
