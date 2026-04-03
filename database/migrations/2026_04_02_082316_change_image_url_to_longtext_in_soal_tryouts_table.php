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
        Schema::table('soal_tryouts', function (Blueprint $table) {
            // Mengubah tipe data image_url menjadi longText agar bisa menampung Base64 yang panjang
            $table->longText('image_url')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('soal_tryouts', function (Blueprint $table) {
            // Mengembalikan ke text biasa jika di-rollback
            $table->text('image_url')->nullable()->change();
        });
    }
};