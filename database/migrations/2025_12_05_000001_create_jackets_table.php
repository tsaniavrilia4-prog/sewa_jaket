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
        Schema::create('jackets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('size'); // S, M, L, XL, XXL
            $table->string('color');
            $table->integer('stock')->default(0);
            $table->decimal('rental_price', 10, 2); // harga sewa per hari
            $table->string('photo')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jackets');
    }
};
