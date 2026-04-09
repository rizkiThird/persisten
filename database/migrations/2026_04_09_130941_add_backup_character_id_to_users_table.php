<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('backup_character_id')->nullable()->after('backup_level');

            // optional (biar aman relasi)
            $table->foreign('backup_character_id')
                ->references('id')
                ->on('streak_characters')
                ->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['backup_character_id']);
            $table->dropColumn('backup_character_id');
        });
    }
};
