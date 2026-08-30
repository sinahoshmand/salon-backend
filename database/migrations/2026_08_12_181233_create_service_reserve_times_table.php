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
        Schema::create('service_reserve_times', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_reserve_date_id')->constrained('service_reserve_dates')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->time('time');
            $table->unique(['service_reserve_date_id', 'time']);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_reserve_times');
    }
};
