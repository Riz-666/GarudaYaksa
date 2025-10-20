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
        Schema::create('gallery', function (Blueprint $table) {
            $table->id();
            $table->string('judul',100);
            $table->text('deskripsi')->nullable();
            $table->string('file_path',100)->nullable();
            $table->enum('tipe',['foto','video'])->index();
            $table->enum('kategori',['kegiatan','fasilitas','acara'])->index();
            $table->enum('status',['menunggu','revisi','ditolak','disetujui'])->index();
            $table->timestamps();
            $table->softDeletes();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gallery');
    }
};
