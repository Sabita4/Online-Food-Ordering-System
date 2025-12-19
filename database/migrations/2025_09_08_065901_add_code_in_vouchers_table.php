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
        Schema::table('vouchers', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained();
            $table->string('code')->unique();
            $table->string('discount_type');
            $table->decimal('discount_value', 8, 2);
            $table->dateTime('valid_from')->nullable();
            $table->dateTime('valid_until')->nullable();
            $table->boolean('used')->default(false);
            $table->dateTime('used_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique(['code']);
            $table->dropColumn(['code', 'discount_type', 'discount_value', 'valid_from', 'valid_until', 'used', 'used_at']);
        });
    }
};
