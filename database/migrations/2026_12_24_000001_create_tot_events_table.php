<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tot_events', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('category')->default('Summit');
            $table->string('date_label')->default('July 17, 2026');
            $table->string('time_label')->nullable();
            $table->string('venue')->default('Oriental Hotel, Lekki, Lagos');
            $table->string('image_path');
            $table->text('summary');
            $table->longText('description');
            $table->text('highlights')->nullable(); // JSON or newline-separated
            $table->string('accent_color')->default('#FF6D37');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tot_events');
    }
};
