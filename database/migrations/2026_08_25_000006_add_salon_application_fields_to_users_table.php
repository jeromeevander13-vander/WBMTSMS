<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('salon_address')->nullable()->after('salon_name');
            $table->string('salon_phone')->nullable()->after('salon_address');
            $table->string('valid_id_path')->nullable()->after('salon_phone');
            $table->string('business_permit_path')->nullable()->after('valid_id_path');
            $table->string('status')->default('approved')->after('business_permit_path');
            $table->text('rejection_reason')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'salon_address',
                'salon_phone',
                'valid_id_path',
                'business_permit_path',
                'status',
                'rejection_reason',
            ]);
        });
    }
};