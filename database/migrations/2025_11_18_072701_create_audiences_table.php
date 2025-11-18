<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audiences', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191)->unique(); // nama tag, ex: 'Bagian Kesekretariatan'
            $table->string('slug', 191)->nullable()->unique(); // opsional, slug untuk kemudahan pencarian
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audiences');
    }
};
