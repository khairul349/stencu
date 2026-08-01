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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('kode_karyawan')->unique();
            $table->string('nama_karyawan');
            $table->string('jenis_kelamin'); // Laki-laki, Perempuan
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('nomor_hp');
            $table->string('jabatan');
            $table->date('tanggal_masuk');
            $table->decimal('gaji', 12, 2);
            $table->string('status')->default('aktif'); // aktif, nonaktif
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
