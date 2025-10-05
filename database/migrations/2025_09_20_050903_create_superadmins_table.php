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
        Schema::create('superadmins', function (Blueprint $table) {
            $table->id();

            // Basic info
            $table->string('social_id')->nullable();
            $table->string('username')->unique();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->unsignedInteger('age')->nullable();
            $table->date('dob')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();

            // Media
            $table->unsignedBigInteger('photo')->nullable();
            $table->string('social_photo')->nullable();

            // Pregnancy-related (not much for superadmin, but keeping for consistency)
            $table->unsignedInteger('child_number')->default(0);
            $table->date('edd_date')->nullable();
            $table->string('edd_calculation_type')->nullable();
            $table->unsignedInteger('pregnancy_week')->nullable();

            // Account settings
            $table->boolean('is_active')->default(1);
            $table->string('status')->default('active');
            $table->string('phone')->nullable();
            $table->string('email')->unique();
            $table->string('password');

            // Extra info
            $table->string('language', 20)->default('en');
            $table->string('country')->nullable();
            $table->boolean('pregnancy_loss')->default(0);
            $table->boolean('baby_already_born')->default(0);
            $table->tinyInteger('login_type')->default(1); // e.g. email/social
            $table->string('user_type')->default('super_admin');

            // Confirmations
            $table->boolean('is_email_confirmed')->default(0);
            $table->boolean('is_profile_complete')->default(0);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('superadmins');
    }
};
