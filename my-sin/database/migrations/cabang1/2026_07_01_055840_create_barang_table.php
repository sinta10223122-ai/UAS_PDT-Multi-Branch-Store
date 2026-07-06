<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {

            $table->id();

            $table->string('kode_barang', 20)->unique();

            $table->string('nama_barang');

            $table->string('kategori');

            $table->text('deskripsi')->nullable();

            $table->decimal('harga', 15, 2);

            $table->string('satuan', 20);

            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
