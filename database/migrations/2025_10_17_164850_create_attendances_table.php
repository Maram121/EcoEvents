<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->onDelete('cascade');
            $table->boolean('attended')->default(false);
            $table->datetime('check_in_time')->nullable();
            $table->datetime('check_out_time')->nullable();
            $table->integer('feedback_rating')->nullable()->min(1)->max(5);
            $table->text('feedback_comment')->nullable();
            $table->timestamps();


            // Add index for better performance
            $table->index('registration_id');
            $table->index('attended');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};