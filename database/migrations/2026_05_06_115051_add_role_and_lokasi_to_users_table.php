<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menambah kolom jabatan
            $table->enum('role', ['super_admin', 'pengurus'])->default('pengurus')->after('email');
            
            // Menambah kolom lokasi (nullable karena super admin tidak diikat di 1 ruangan)
            $table->foreignId('lokasi_id')->nullable()->constrained('lokasis')->onDelete('set null')->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['lokasi_id']);
            $table->dropColumn(['role', 'lokasi_id']);
        });
    }
};
