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
        Schema::create('ketersediaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ustadz_id')->constrained('ustadzs')->onDelete('cascade');
            $table->date('tanggal');
            $table->enum('status', ['tersedia', 'tidak_tersedia'])->default('tersedia');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ketersediaans');
    }
};
