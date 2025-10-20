<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // FK untuk pendaftaran
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->foreign('user_id')
                  ->references('id')->on('users')
                  ->onDelete('cascade');
        });

        // FK untuk dokumen_pendaftaran
        Schema::table('dokumen_pendaftaran', function (Blueprint $table) {
            $table->foreign('pendaftaran_id')
                  ->references('id')->on('pendaftaran')
                  ->onDelete('cascade');
        });

        // FK untuk testimoni
        Schema::table('testimoni', function (Blueprint $table) {
            $table->foreign('pendaftaran_id')
                  ->references('id')->on('pendaftaran')
                  ->onDelete('cascade');

            $table->foreign('disetujui_oleh')
                  ->references('id')->on('users') // Pastikan users ada softDeletes jika ini set null
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('testimoni', function (Blueprint $table) {
            $table->dropForeign(['disetujui_oleh']);
            $table->dropForeign(['pendaftaran_id']);
        });

        Schema::table('dokumen_pendaftaran', function (Blueprint $table) {
            $table->dropForeign(['pendaftaran_id']);
        });

        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
    }
};
