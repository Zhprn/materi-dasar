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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150); // Sesuai dengan varchar(150) [cite: 12]
            $table->integer('price'); // Sesuai dengan int [cite: 13]
            $table->integer('stock'); // Sesuai dengan int [cite: 14]
            $table->text('description'); // Sesuai dengan text [cite: 15]
            $table->timestamps(); // Menambahkan created_at dan updated_at [cite: 16, 17]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};