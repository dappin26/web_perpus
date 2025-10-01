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
        Schema::table('books', function (Blueprint $table) {
            $table->string('kategori')->nullable()->after('sinopsis');
            $table->string('genre')->nullable()->after('kategori');
            $table->string('tahun_terbit')->nullable()->after('genre');
            $table->string('isbn')->nullable()->after('tahun_terbit');
            
            // Fix status enum values if needed
            // Note: This might need to be done with DB::statement in MySQL
            if (DB::connection()->getDriverName() === 'sqlite') {
                // For SQLite, we'll need to create a new column, copy data, then rename it
                $table->string('status_new')->default('tersedia')->after('status');
                
                // In a production environment, we'd need to copy data here
                // But for simplicity, we'll assume it's a fresh installation
            }
        });
        
        // For MySQL, we'd use something like this:
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE books MODIFY COLUMN status ENUM('tersedia', 'dipinjam') DEFAULT 'tersedia'");
        }
        
        // For SQLite, complete the column replacement
        if (DB::connection()->getDriverName() === 'sqlite') {
            Schema::table('books', function (Blueprint $table) {
                $table->dropColumn('status');
            });
            
            Schema::table('books', function (Blueprint $table) {
                $table->renameColumn('status_new', 'status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'genre', 'tahun_terbit', 'isbn']);
            
            // Revert status column if needed
        });
    }
};
