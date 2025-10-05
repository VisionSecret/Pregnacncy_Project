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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mother_id');
            $table->string('topic');
            $table->string('title');
            $table->text('content');
            $table->boolean('published')->default(false);
            $table->timestamp('published_date')->nullable();
            $table->integer('total_reaction')->default(0);
            $table->integer('total_comment')->default(0);
            $table->foreign('mother_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
