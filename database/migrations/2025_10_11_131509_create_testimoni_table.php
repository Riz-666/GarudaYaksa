<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimoni', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pendaftaran_id'); // FK ke pendaftaran
            $table->text('isi'); // isi testimoni
            $table->boolean('is_featured')->default(false);
            $table->unsignedBigInteger('disetujui_oleh')->nullable(); // FK ke admin
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes(); // soft delete

            // Index
            $table->index('pendaftaran_id');
            $table->index('disetujui_oleh');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimoni');
    }
};
