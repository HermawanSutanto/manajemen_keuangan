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
    Schema::create('stock_prices', function (Blueprint $table) {
        $table->id();
        $table->string('symbol'); // kode saham
        $table->decimal('price', 15, 2); // harga saham
        $table->timestamp('fetched_at'); // waktu diambil
        $table->timestamps();
    });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_prices');
    }
};
