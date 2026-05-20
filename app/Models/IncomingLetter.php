<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncomingLetter extends Model
{
    // 1. Mengizinkan form menyimpan data ke kolom-kolom tabel
    protected $guarded = ['id'];

    // 2. Mendaftarkan relasi balikan
    public function disposition()
    {
        return $this->belongsTo(Disposition::class);
    }

    // 3. Logika Otomatisasi (Hooks)
    protected static function booted()
    {
        static::creating(function ($letter) {
            // A. Set tanggal masuk otomatis jadi hari ini
            $letter->tanggal_masuk = now()->format('Y-m-d');

            // B. Cari surat terakhir di tahun yang sama
            $tahunIni = now()->format('Y');
            $suratTerakhir = static::whereYear('tanggal_masuk', $tahunIni)
                                   ->orderBy('nomor_urut', 'desc')
                                   ->first();

            // C. Hitung nomor urut baru
            $nomorUrutBaru = $suratTerakhir ? $suratTerakhir->nomor_urut + 1 : 1;
            $letter->nomor_urut = $nomorUrutBaru;

            // D. Rakit nomor agenda otomatis (Format: 001)
            $letter->nomor_agenda = str_pad($nomorUrutBaru, 3, '0', STR_PAD_LEFT);
        });
    }
}