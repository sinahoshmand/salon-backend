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
        Schema::create('salons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salon_owner_id')->constrained("salon_owners")
                ->onDelete('cascade')->onUpdate('cascade');
            $table->string('name')->index();
            $table->string('slug');
            $table->text('small_desc')->nullable();
            $table->mediumText('description')->nullable();
            $table->string('video')->nullable();
            $table->json('faqs')->nullable();
            $table->json('coordinates')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->json('social_media')->nullable();
            $table->json('benefits')->nullable();
            $table->json('opening_hours')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salons');
    }
};
