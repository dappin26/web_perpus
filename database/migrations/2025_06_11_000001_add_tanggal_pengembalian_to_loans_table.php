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
        Schema::table('loans', function (Blueprint $table) {
            $table->date('tanggal_pengembalian')->nullable()->after('tanggal_kembali');
            // Rename 'catatan' to 'keterangan' if the column exists
            if (Schema::hasColumn('loans', 'catatan')) {
                $table->renameColumn('catatan', 'keterangan');
            } else if (!Schema::hasColumn('loans', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn('tanggal_pengembalian');
            
            // Reverse rename if keterangan column exists
            if (Schema::hasColumn('loans', 'keterangan')) {
                $table->renameColumn('keterangan', 'catatan');
            }
        });
    }
};
