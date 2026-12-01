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
        Schema::create('barang_bundles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barang')->cascadeOnDelete();
            $table->integer('qty'); // Minimal/kelipatan jumlah beli untuk harga bundle (misal: 5)
            $table->decimal('harga_bundle', 12, 2); // Harga total untuk qty tersebut (misal: 14000)
            $table->string('nama_bundle', 100)->nullable(); // Opsional, misal: "Paket Hemat 5 Pcs"
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->unique(['barang_id', 'qty']);
            $table->index(['barang_id', 'aktif']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_bundles');
    }
};

