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
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat', 150);
            $table->string('judul', 150);
            $table->enum('sifat', ['Biasa', 'Segera', 'Penting']);
            $table->string('lampiran', 100)->nullable();
            $table->string('tempat', 100);
            $table->date('tanggal');
            $table->time('waktu_mulai');
            $table->foreignId('created_by')
                ->constrained('users')
                ->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
