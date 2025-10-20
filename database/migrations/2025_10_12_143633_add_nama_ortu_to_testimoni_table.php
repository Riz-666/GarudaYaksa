<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('testimoni', function (Blueprint $table) {
            // Tambahkan kolom user_id
            $table->unsignedBigInteger('user_id')->nullable(); // Gunakan nullable() jika data lama tidak memiliki user_id

            // Tambahkan Foreign Key Constraint
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null'); // Atau 'cascade' jika ingin testimoni ikut dihapus saat user dihapus
        });
    }

    public function down()
    {
        Schema::table('testimoni', function (Blueprint $table) {
            // Hapus Foreign Key dulu sebelum menghapus kolom
            $table->dropForeign(['user_id']);

            // Hapus kolom user_id
            $table->dropColumn('user_id');
        });
    }
};

