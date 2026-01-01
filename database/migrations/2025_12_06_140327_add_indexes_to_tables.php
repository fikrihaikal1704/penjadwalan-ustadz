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
        // Indexes for users table
        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
            $table->index('is_verified');
            $table->index(['role', 'is_verified']);
        });

        // Indexes for jadwals table
        Schema::table('jadwals', function (Blueprint $table) {
            $table->index('masjid_id');
            $table->index('ustadz_id');
            $table->index('kategori_id');
            $table->index('tanggal');
            $table->index('status');
            $table->index('konfirmasi_ustadz');
            $table->index(['ustadz_id', 'tanggal', 'waktu']);
            $table->index(['masjid_id', 'status']);
        });

        // Indexes for ketersediaans table
        Schema::table('ketersediaans', function (Blueprint $table) {
            $table->index('ustadz_id');
            $table->index('tanggal');
            $table->index('status');
            $table->index(['ustadz_id', 'tanggal']);
        });

        // Indexes for masjids table
        Schema::table('masjids', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('kota');
            $table->index('provinsi');
        });

        // Indexes for ustadzs table
        Schema::table('ustadzs', function (Blueprint $table) {
            $table->index('user_id');
        });

        // Indexes for galleries table
        if (Schema::hasTable('galleries')) {
            Schema::table('galleries', function (Blueprint $table) {
                $table->index('masjid_id');
                $table->index('ustadz_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['is_verified']);
            $table->dropIndex(['role', 'is_verified']);
        });

        Schema::table('jadwals', function (Blueprint $table) {
            $table->dropIndex(['masjid_id']);
            $table->dropIndex(['ustadz_id']);
            $table->dropIndex(['kategori_id']);
            $table->dropIndex(['tanggal']);
            $table->dropIndex(['status']);
            $table->dropIndex(['konfirmasi_ustadz']);
            $table->dropIndex(['ustadz_id', 'tanggal', 'waktu']);
            $table->dropIndex(['masjid_id', 'status']);
        });

        Schema::table('ketersediaans', function (Blueprint $table) {
            $table->dropIndex(['ustadz_id']);
            $table->dropIndex(['tanggal']);
            $table->dropIndex(['status']);
            $table->dropIndex(['ustadz_id', 'tanggal']);
        });

        Schema::table('masjids', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['kota']);
            $table->dropIndex(['provinsi']);
        });

        Schema::table('ustadzs', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
        });

        if (Schema::hasTable('galleries')) {
            Schema::table('galleries', function (Blueprint $table) {
                $table->dropIndex(['masjid_id']);
                $table->dropIndex(['ustadz_id']);
            });
        }
    }
};
