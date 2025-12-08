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
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();          // Example: Kilogram, Gram, Box
            $table->string('abbreviation')->nullable(); // Example: kg, g, box

            $table->boolean('is_base')->default(false); // Only 1 per product
            $table->decimal('multiplier', 10, 4)->default(1);
            // 1 kilo = 1000 grams (multiplier 1000 if base = gram)
            // 1 gallon = 3.7854 liters (if base = liter)

            $table->enum('type', ['purchase', 'sell', 'both'])->default('both');

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
