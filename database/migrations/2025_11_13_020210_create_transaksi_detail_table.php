<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('transaksi_detail', function (Blueprint $table) {
        $table->id();
        $table->foreignId('transaksi_penggunaan_id')->constrained('transaksi_penggunaan')->onDelete('cascade');
        $table->foreignId('alat_id')->constrained('alat')->onDelete('cascade');
        $table->integer('jumlah');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_detail');
    }
};
