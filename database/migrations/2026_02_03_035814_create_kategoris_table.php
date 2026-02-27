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
        // database/migrations/..._create_kategoris_table.php
Schema::create('kategoris', function (Blueprint $table) {
    $table->integer('id_kategori')->primary(); // Primary key bukan auto-increment
    $table->string('ket_kategori', 30);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategoris');
    }
};
