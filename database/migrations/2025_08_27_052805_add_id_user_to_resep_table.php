<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resep', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user')->after('id_resep')->nullable();

            // relasi ke tabel user_login
            $table->foreign('id_user')
                  ->references('id_user')
                  ->on('user_login')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('resep', function (Blueprint $table) {
            $table->dropForeign(['id_user']);
            $table->dropColumn('id_user');
        });
    }
};
