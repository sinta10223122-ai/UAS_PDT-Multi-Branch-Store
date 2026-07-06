<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_cabang', function (Blueprint $table) {

            $table->id();

            $table->foreignId('barang_id')
                ->constrained('barang')
                ->cascadeOnDelete();

            $table->foreignId('cabang_id')
                ->constrained('cabang')
                ->cascadeOnDelete();

            $table->integer('stok')->default(0);

            $table->integer('stok_minimum')->default(5);

            $table->timestamps();

            $table->unique([
                'barang_id',
                'cabang_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_cabang');
    }
};
