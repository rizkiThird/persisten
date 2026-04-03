<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('streak_characters', function (Blueprint $table) {
            $table->id();

            $table->string('nama');
            $table->string('svg_path');

            $table->integer('min_level');

            $table->enum('animation', [
                'bounce',
                'float',
                'wiggle',
                'spin',
                'pulse'
            ]);

            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('streak_characters');
    }
};
