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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Basic info
            $table->string('social_id')->nullable();
            $table->string('username');
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->integer('age')->nullable();
            $table->string('gender')->nullable();

            // Profile photo
            $table->string('photo')->nullable();
            $table->string('social_photo')->nullable();

            // Pregnancy related
            $table->integer('child_number')->nullable();
            $table->dateTime('edd_date')->nullable();
            $table->string('edd_calculation_type')->nullable();

            // Credentials
            $table->string('email')->unique();
            $table->string('password');

            // Profile details
            $table->string('language')->nullable();
            $table->string('country')->nullable();

            // Pregnancy history
            $table->integer('pregnancy_loss')->default(0);
            $table->dateTime('pregnancy_loss_date')->nullable();
            $table->integer('baby_already_born')->default(0);

            // Auth info
            $table->string('login_type')->nullable(); // 1=email, 2=google, 3=facebook, 4=twitter
            $table->string('user_type')->default('general_user');

            // Subscription / account
            $table->string('subscription')->default('Free');
            $table->string('password_reset_token')->nullable();
            $table->string('reset_password_expire')->nullable();
            $table->string('confirm_email_token')->nullable();
            $table->boolean('is_email_confirmed')->default(false);
            $table->boolean('is_profile_complete')->default(false);

            // Other dates
            $table->dateTime('lmp_date')->nullable();
            $table->boolean('deleted')->default(false);
            $table->dateTime('deleted_date')->nullable();

            $table->timestamps(); // created_at & updated_at
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
