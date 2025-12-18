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
        Schema::table('attendances', function (Blueprint $table) {
            // Menambahkan kolom time_in (Masuk) sebagai string/time dan wajib
            // Pastikan kolom ini nullable jika status non-hadir tidak memerlukan jam
            $table->time('time_in')->nullable()->after('date'); 
            
            // Menambahkan kolom time_out (Pulang) dan boleh null
            $table->time('time_out')->nullable()->after('time_in'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Definisikan cara menghapus kolom saat rollback
            $table->dropColumn('time_in');
            $table->dropColumn('time_out');
        });
    }
};
