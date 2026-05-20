<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $disposisi = ['Region Head', 'Operation Head', 'Bussines Support Head'];
    foreach ($disposisi as $jabatan) {
        \App\Models\Disposition::create(['name' => $jabatan]);
        }
    }
}
