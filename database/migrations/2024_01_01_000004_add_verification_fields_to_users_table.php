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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->boolean('is_email_verified')->default(false)->after('phone');
            $table->boolean('is_phone_verified')->default(false)->after('is_email_verified');
            $table->string('otp_code', 6)->nullable()->after('is_phone_verified');
            $table->timestamp('otp_expires_at')->nullable()->after('otp_code');
            $table->string('email_verification_token')->nullable()->after('otp_expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'is_email_verified',
                'is_phone_verified',
                'otp_code',
                'otp_expires_at',
                'email_verification_token'
            ]);
        });
    }
};
