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
            $table->string('name', 100); // Sesuai dengan varchar(100) [cite: 21]
            $table->string('email', 150)->unique(); // Sesuai dengan varchar(150) [cite: 22]
            $table->string('password', 255); // Sesuai dengan varchar(255) [cite: 23]
            $table->timestamps(); // Menambahkan created_at dan updated_at [cite: 24, 25]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};