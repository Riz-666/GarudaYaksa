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
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->string('no_pendaftaran', 50)->unique()->index();
            $table->year('tahun_ajaran');
            $table->unsignedBigInteger('user_id')->index();
            $table->integer('usia_anak')->nullable();
            $table->enum('program', ['tk_a', 'tk_b', 'kb_a', 'kb_b'])->index();
            $table->string('nama_siswa', 100);
            $table->string('nik_siswa', 20)->nullable()->index();
            $table->string('ttl_siswa', 100)->nullable();
            $table->enum('jenis_pendaftaran', ['baru', 'pindahan', 'naik_kelas'])->index();
            $table->enum('jenis_kelamin', ['L', 'P'])->index();
            $table->integer('tinggi_badan')->nullable();
            $table->integer('berat_badan')->nullable();
            $table->string('golongan_darah', 5)->nullable();
            $table->integer('anak_ke')->nullable();
            $table->text('alamat')->nullable();
            $table->string('nama_ayah', 100)->nullable();
            $table->date('ttl_ayah')->nullable();
            $table->string('pendidikan_ayah', 100)->nullable();
            $table->string('pekerjaan_ayah', 100)->nullable();
            $table->decimal('penghasilan_ayah', 20, 2)->nullable();
            $table->string('nama_ibu', 100)->nullable();
            $table->date('ttl_ibu')->nullable();
            $table->string('pekerjaan_ibu', 100)->nullable();
            $table->string('pendidikan_ibu', 100)->nullable();
            $table->decimal('penghasilan_ibu', 20, 2)->nullable();
            $table->string('hp_ortu', 20)->nullable();
            $table->string('no_hp_darurat', 20)->nullable();
            $table->text('catatan_khusus')->nullable();
            $table->enum('status', ['diajukan', 'diproses', 'diterima'])->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
