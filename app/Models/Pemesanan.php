<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    protected $fillable = [
        'nama',
        'kursi',
        'status',
    ];

    protected $casts = [
        'kursi' => 'array',
    ];
}
