<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {

        Schema::create('admin_tryouts', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tryout');
            $table->date('tanggal');
            $table->foreignId('id_pengguna')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('admin_tryouts');
    }
};
