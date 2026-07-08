<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_moments', function (Blueprint $table) {
            $table->id();
            $table->text('caption');
            $table->unsignedTinyInteger('art_type')->default(1); // 1, 2, atau 3 -> pilih ilustrasi
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_moments');
    }
};
