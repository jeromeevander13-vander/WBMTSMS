<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'salon_name',
                'salon_address',
                'salon_phone',
                'valid_id_path',
                'business_permit_path',
                'status',
                'rejection_reason',
                'loyalty_reward',
                'loyalty_stamps_required',
                'loyalty_spend_required',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('salon_name')->nullable();
            $table->string('salon_address')->nullable();
            $table->string('salon_phone')->nullable();
            $table->string('valid_id_path')->nullable();
            $table->string('business_permit_path')->nullable();
            $table->string('status')->default('approved');
            $table->text('rejection_reason')->nullable();
            $table->string('loyalty_reward')->nullable()->default('Free Hair Treatment');
            $table->integer('loyalty_stamps_required')->default(5);
            $table->decimal('loyalty_spend_required', 10, 2)->default(30.00);
        });
    }
};
