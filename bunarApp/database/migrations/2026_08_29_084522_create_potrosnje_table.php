<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('potrosnje', function (Blueprint $table) {
            $table->id();

            $table->foreignId('bunar_id')
                ->constrained('bunari')
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('godina');
            $table->unsignedTinyInteger('mesec');

            $table->decimal('utrosak_vode', 12, 2)->nullable();
            $table->decimal('utrosak_kanalizacije', 12, 2)->nullable();
            $table->decimal('cena', 12, 2)->nullable();

            $table->timestamps();

            $table->unique(
                ['bunar_id', 'godina', 'mesec'],
                'potrosnje_bunar_godina_mesec_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('potrosnje');
    }
};
