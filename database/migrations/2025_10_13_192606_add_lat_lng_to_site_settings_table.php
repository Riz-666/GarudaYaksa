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
        Schema::table('site_setting', function (Blueprint $table) {
            // Tambahkan kolom latitude dan longitude
            // Decimal(10,8) untuk latitude karena rentangnya -90 sampai 90
            // Decimal(11,8) untuk longitude karena rentangnya -180 sampai 180
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('site_setting', function (Blueprint $table) {
            // Hapus kolom latitude dan longitude jika rollback
            $table->dropColumn(['latitude', 'longitude']);
        });
    }
};
