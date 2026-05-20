<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('incoming_letters', function (Blueprint $table) {
        $table->id();
        $table->integer('nomor_urut');
        $table->string('nomor_agenda');
        $table->date('tanggal_surat');
        $table->date('tanggal_masuk');
        $table->string('nomor_surat');
        $table->enum('jenis_surat', ['Internal', 'Eksternal']);
        $table->string('pengirim');
        $table->text('perihal');
        
        $table->foreignId('disposition_id')->nullable()->constrained('dispositions')->nullOnDelete();
        
        $table->timestamps();
     });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incoming_letters');
    }
};
