<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fixed_salon_times', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salon_id')
                ->constrained('salons')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->time('time');
            $table->unique(['salon_id', 'time']);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fixed_salon_times');
    }
};
