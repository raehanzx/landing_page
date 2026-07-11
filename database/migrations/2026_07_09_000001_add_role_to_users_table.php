<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // default 'guru' karena pendaftaran publik (lewat /daftar-guru) jauh lebih sering
            // dibanding pendaftaran admin/staff yang biasanya dibuat manual
            $table->string('role')->default('guru')->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
