<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::table('system_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pengguna')->nullable()->after('id');
        });
    }


    public function down(): void
    {
        Schema::table('system_logs', function (Blueprint $table) {
            //
        });
    }
};
