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
        Schema::create('tbl_shu', function (Blueprint $table) {
            $table->id();
            $table->string('cc');
            $table->string('nama');
            $table->decimal('shuaktif', 15, 2)->default(0);
            $table->decimal('bungarela', 15, 2)->default(0);
            $table->decimal('retbu', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->integer('tahun');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_shu');
    }
};
