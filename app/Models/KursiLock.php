<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KursiLock extends Model
{
    protected $fillable = [
        'kode_kursi',
        'session_id',
        'expired_at'
    ];

    protected $dates = ['expired_at'];
}
