<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::create('minat_bakats', function (Blueprint $table) {
            $table->id();
            $table->text('pertanyaan');
            $table->string('kategori');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('minat_bakats');
    }
};
