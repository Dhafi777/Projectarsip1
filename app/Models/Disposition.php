<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disposition extends Model
{
    // 1. Mengizinkan form untuk menyimpan data nama jabatan
    protected $guarded = ['id'];

    // 2. Mendaftarkan relasi "Satu ke Banyak"
    public function incomingLetters()
    {
        return $this->hasMany(IncomingLetter::class);
    }
}