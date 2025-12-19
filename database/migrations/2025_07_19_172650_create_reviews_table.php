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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // ✅ must be nullable for onDelete('set null') to work
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');

            // ✅ same here
            $table->foreignId('food_id')->nullable()->constrained()->onDelete('set null');

            $table->integer('rating');
            $table->text('comment')->nullable();
            $table->string('imagephoto')->nullable(); // image upload field
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
