<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Costume extends Model
{
    protected $fillable = [
        'nama_kostum',
        'karakter',
        'ukuran',
        'harga_sewa',
        'deskripsi',
        'image',
    ];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}
