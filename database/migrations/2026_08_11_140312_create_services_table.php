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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salon_id')->constrained("salons")
                ->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('category_id')->constrained("categories")
                ->onDelete('cascade')->onUpdate('cascade');
            $table->string('name')->index();
            $table->string('image')->nullable();
            $table->string('slug');
            $table->decimal('price' , 20 , 3)->default(0);
            $table->decimal('price_usd' , 20 , 3)->default(0);
            $table->integer('duration')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
