<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('hasil_latihans', function (Blueprint $table) {
            $table->json('list_jawaban')->nullable();
        });
    }


    public function down(): void
    {
        Schema::table('hasil_latihans', function (Blueprint $table) {
            //
        });
    }
};
