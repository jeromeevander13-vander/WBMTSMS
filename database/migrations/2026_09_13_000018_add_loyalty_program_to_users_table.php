<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('loyalty_reward')->nullable()->default('Free Hair Treatment');
            $table->integer('loyalty_stamps_required')->default(5);
            $table->decimal('loyalty_spend_required', 10, 2)->default(30.00);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['loyalty_reward', 'loyalty_stamps_required', 'loyalty_spend_required']);
        });
    }
};
