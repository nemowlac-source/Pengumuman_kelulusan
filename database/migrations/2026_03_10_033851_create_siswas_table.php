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
    Schema::create('siswas', function (Blueprint $table) {
        $table->id();
        $table->string('nisn')->unique(); // NISN tidak boleh sama
        $table->string('nama_lengkap');
        $table->date('tanggal_lahir'); // Untuk verifikasi tambahan
        $table->string('token')->unique()->nullable(); // Fitur advanced (opsional)
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
