<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('biaya_pendidikan', function (Blueprint $table) {
            $table->id();
            $table->enum('program', ['kb', 'tk_a', 'tk_b'])->index();
            $table->enum('jenis_biaya', ['uang_pangkal', 'SPP', 'seragam', 'buku', 'kegiatan'])->index();
            $table->decimal('nominal', 20, 2);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biaya_pendidikan');
    }
};
