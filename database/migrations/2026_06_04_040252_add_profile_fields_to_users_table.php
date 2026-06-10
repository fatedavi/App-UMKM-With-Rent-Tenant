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
        Schema::table('users', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('alamat');
            $table->string('kategori_usaha')->nullable()->after('deskripsi');
            $table->year('tahun_berdiri')->nullable()->after('kategori_usaha');
            $table->string('instagram')->nullable()->after('tahun_berdiri');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'kategori_usaha', 'tahun_berdiri', 'instagram']);
        });
    }
};
