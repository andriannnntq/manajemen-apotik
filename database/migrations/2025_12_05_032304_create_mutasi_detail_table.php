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
        Schema::create('mutasi_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mutasi_id')->constrained('mutasi')->onDelete('cascade');
            $table->foreignId('obat_id')->constrained('obat')->onDelete('restrict');
            $table->integer('qty');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasi_detail');
    }
};
