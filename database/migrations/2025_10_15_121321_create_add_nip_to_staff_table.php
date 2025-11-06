<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('guru_staff', function (Blueprint $table) {
            $table->string('nip', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('guru_staff', function (Blueprint $table) {
            // Hapus kolom latitude dan longitude jika rollback
            $table->dropColumn(['nip']);
        });
    }
};
