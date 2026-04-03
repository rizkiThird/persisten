<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::table('universitas', function (Blueprint $table) {
            $table->string('lokasi')->nullable()->after('nama_univ');
        });
    }

    public function down()
    {
        Schema::table('universitas', function (Blueprint $table) {
            $table->dropColumn('lokasi');
        });
    }
};
