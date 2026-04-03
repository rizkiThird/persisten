<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('prodis', function (Blueprint $table) {
            $table->boolean('deleted_by_univ')->default(false)->after('is_deleted');
        });
    }


    public function down(): void
    {
        Schema::table('prodis', function (Blueprint $table) {
            //
        });
    }
};
