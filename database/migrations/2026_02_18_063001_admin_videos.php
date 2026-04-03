<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('admin_videos', function (Blueprint $table) {
            $table->id();
            $table->string('subtes');
            $table->string('judul_video');
            $table->text('iframe');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        //
    }
};
