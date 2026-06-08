<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();
            $table->string('barcode_toko', 8)->notNull();
            $table->string('nama_toko', 50)->notNull();
            $table->double('lat_toko')->notNull();
            $table->double('lng_toko')->notNull();
            $table->double('acc_toko')->notNull();
            $table->double('lat_sales')->notNull();
            $table->double('lng_sales')->notNull();
            $table->double('acc_sales')->notNull();
            $table->double('jarak_aktual')->notNull()->comment('meter');
            $table->double('threshold_efektif')->notNull()->comment('meter');
            $table->enum('status', ['diterima', 'ditolak'])->notNull();
            $table->foreign('barcode_toko')->references('barcode')->on('lokasi_toko')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
