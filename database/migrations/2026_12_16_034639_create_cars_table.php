<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('brand', 50);
            $table->string('model', 50);
            $table->string('plate_number', 15)->unique();
            $table->enum('type', ['Economy', 'Sedan', 'SUV', 'MPV', 'Luxury']);
            $table->unsignedTinyInteger('seats')->default(5);
            $table->enum('transmission', ['Automatic', 'Manual'])->default('Automatic');
            $table->decimal('daily_rate', 8, 2);
            $table->enum('status', ['available', 'maintenance'])->default('available');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};