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
    Schema::create('kelulusans', function (Blueprint $table) {
        $table->id();
        // Foreign key menyambung ke tabel siswas
        $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
        $table->enum('status', ['LULUS', 'TIDAK LULUS']);
        $table->decimal('nilai_akhir', 5, 2)->nullable(); // Contoh format nilai: 85.50
        $table->text('pesan_khusus')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelulusans');
    }
};
