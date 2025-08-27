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
        Schema::create('resep', function (Blueprint $table) {
            $table->id('id_resep'); // primary key
            $table->unsignedBigInteger('id_user'); // foreign key ke user
            $table->string('nama_makanan', 100);
            $table->string('asal_makanan', 100);
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable(); // kalau ada upload gambar
            $table->timestamps();

            // relasi ke tabel users (kalau table kamu namanya user_login tinggal sesuaikan)
            $table->foreign('id_user')->references('id_user')->on('user_login')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resep');
    }
};
