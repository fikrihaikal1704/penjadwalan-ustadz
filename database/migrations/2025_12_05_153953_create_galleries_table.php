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
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ustadz_id')->nullable()->constrained('ustadzs')->onDelete('cascade');
            $table->foreignId('masjid_id')->nullable()->constrained('masjids')->onDelete('cascade');
            $table->string('gambar');
            $table->string('judul')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
            
            // Ensure either ustadz_id or masjid_id is set
            $table->index(['ustadz_id', 'masjid_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
