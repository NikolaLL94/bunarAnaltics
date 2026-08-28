<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('bunari_frekvencije');
        Schema::create('bunari_frekvencije', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bunar_id')->constrained('bunari')->cascadeOnDelete();
            $table->decimal('frekvencija', 10, 2);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bunari_frekvencije');
    }
};
