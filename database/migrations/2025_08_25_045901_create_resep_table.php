<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resep', function (Blueprint $table) {
            $table->id('id_resep'); // Primary key
            $table->unsignedBigInteger('id_user'); // Foreign key ke user_login
            $table->string('nama_makanan', 100);
            $table->string('asal_makanan', 100);
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();

            // Foreign Key Constraint
            $table->foreign('id_user')
                  ->references('id')
                  ->on('user_login')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resep');
    }
};
