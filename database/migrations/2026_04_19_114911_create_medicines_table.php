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
    Schema::create('medicines', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('generic_name');
        $table->string('category'); // Antibiotic, Painkiller etc
        $table->string('manufacturer');
        $table->decimal('price', 10, 2);
        $table->integer('stock_quantity');
        $table->integer('minimum_stock')->default(10); // alert level
        $table->date('expiry_date');
        $table->string('unit'); // tablet, syrup, injection
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
