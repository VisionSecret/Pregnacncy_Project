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
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->unique();
            $table->string('password');

            $table->string('designation')->nullable();
            $table->string('hospital')->nullable();
            $table->text('bio_data')->nullable();
            $table->integer('experience_years')->default(0);

            $table->date('joined_date')->nullable();
            $table->json('availability')->nullable(); // ✅ availability stored as JSON
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
