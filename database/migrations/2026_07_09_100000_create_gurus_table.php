<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gurus', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();

            // data pendaftaran guru
            $table->text('alamat');
            $table->string('no_ktp', 30);
            $table->string('lulusan');
            $table->date('tanggal_lahir');
            $table->string('ktp_path')->nullable();
            $table->string('ijazah_path')->nullable();
            $table->text('keahlian')->nullable();
            $table->string('status')->default('draft'); // draft | diajukan

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gurus');
    }
};
