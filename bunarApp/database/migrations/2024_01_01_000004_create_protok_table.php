<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('protok', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('godina');
            $table->unsignedTinyInteger('mesec');
            $table->unsignedSmallInteger('broj_dana');
            $table->unsignedSmallInteger('broj_sati');
            $table->foreignId('bunar_id')->constrained('bunari')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('protok');
    }
};
